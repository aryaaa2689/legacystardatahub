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
        // 1. Explicit Agent Check: Look strictly at the agent_price column
        if ($user->role === 'agent' && $plan->agent_price > 0) {
            return $plan->agent_price;
        }

        // 2. Reseller Check: Look at the reseller_price column (for the role OR active storefront)
        $hasStorefront = $user->storefront && in_array($user->storefront->status, ['active', 'approved']);
        if (($user->role === 'reseller' || $hasStorefront) && $plan->reseller_price > 0) {
            return $plan->reseller_price;
        }

        // 3. Default: Standard users get the retail sell price
        return $plan->sell_price > 0 ? $plan->sell_price : $plan->base_price; 
    }

    public function index()
    {
        $user = auth()->user();
        
        // Map the plans and dynamically assign the correct display price
        $plans = DataPlan::with('network')->where('is_active', true)->get()->map(function($plan) use ($user) {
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
            // 1. Deduct the exact role-based money from the buyer's wallet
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
                $commission = $amountToCharge * 0.03;
                
                $referrerWallet = $user->referrer->wallet;
                
                if (!$referrerWallet) {
                    $referrerWallet = new \App\Models\Wallet(['user_id' => $user->referrer->id, 'balance' => 0.00]);
                }
                
                $referrerWallet->balance += $commission;
                $referrerWallet->save();
            }

            // 4. Commit all database changes permanently
            DB::commit();
            return redirect()->route('dashboard')->with('success', "Successfully sent {$plan->name} to {$request->phone}!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Purchase failed: ' . $e->getMessage());
        }
    }
}