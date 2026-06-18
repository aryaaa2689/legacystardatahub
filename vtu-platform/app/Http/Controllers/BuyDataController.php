<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPlan;
use App\Models\Network;
use App\Services\VTU\VtuProviderInterface;
use Illuminate\Support\Facades\DB;

class BuyDataController extends Controller
{
    private function getUserPrice($user, $plan)
    {
        if ($user->role === 'agent' && $plan->agent_price) {
            return $plan->agent_price;
        }
        if ($user->role === 'reseller' && $plan->reseller_price) {
            return $plan->reseller_price;
        }
        return $plan->sell_price; 
    }

    public function index()
    {
        $user = auth()->user();
        
        $plans = DataPlan::where('is_active', true)->get()->map(function($plan) use ($user) {
            $plan->display_price = $this->getUserPrice($user, $plan);
            return $plan;
        });

        return view('buy-data', compact('plans'));
    }

    public function process(Request $request, VtuProviderInterface $vtuEngine)
    {
        $request->validate([
            'plan_id' => 'required|exists:data_plans,id',
            'phone' => 'required|string|min:10',
        ]);

        $user = auth()->user();
        $plan = DataPlan::findOrFail($request->plan_id);
        $network = Network::findOrFail($plan->network_id);

        $amountToCharge = $this->getUserPrice($user, $plan);

        if (!$user->wallet || $user->wallet->balance < $amountToCharge) {
            return back()->with('error', 'Insufficient balance. Please fund your wallet.');
        }

        // Start a safe Database Transaction
        DB::beginTransaction();

        try {
            // 1. Deduct the money from the buyer's wallet
            $user->wallet->balance -= $amountToCharge;
            $user->wallet->save();

            $reference = 'TXN-' . strtoupper(uniqid());

            // 2. Call the API Engine
            $response = $vtuEngine->buyData(
                $request->phone,
                $network->name,
                $plan->api_plan_id,
                $reference
            );

            // 3. REFERRAL PAYOUT ENGINE (3% Commission)
            if ($user->referrer) {
                // Calculate 3% of the total order value
                $commission = $amountToCharge * 0.03;
                
                $referrerWallet = $user->referrer->wallet;
                
                // Create a wallet for the referrer if they don't have one yet
                if (!$referrerWallet) {
                    $referrerWallet = new \App\Models\Wallet(['user_id' => $user->referrer->id, 'balance' => 0.00]);
                }
                
                // Deposit the commission
                $referrerWallet->balance += $commission;
                $referrerWallet->save();
            }

            // 4. Commit all database changes permanently
            DB::commit();
            return redirect()->route('dashboard')->with('success', "Successfully sent {$plan->name} to {$request->phone}!");

        } catch (\Exception $e) {
            // Cancel everything (including the referral payout) if the network fails
            DB::rollBack();
            return back()->with('error', 'Purchase failed: ' . $e->getMessage());
        }
    }
}