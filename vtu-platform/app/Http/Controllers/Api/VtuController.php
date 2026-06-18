<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataPlan;
use App\Models\Network;
use App\Services\VTU\VtuProviderInterface;
use Illuminate\Support\Facades\DB;

class VtuController extends Controller
{
    // Helper function to get the correct B2B pricing
    private function getUserPrice($user, $plan)
    {
        if ($user->role === 'agent' && $plan->agent_price) return $plan->agent_price;
        if ($user->role === 'reseller' && $plan->reseller_price) return $plan->reseller_price;
        return $plan->sell_price;
    }

    // 1. ENDPOINT: Buy Data
    public function purchase(Request $request, VtuProviderInterface $vtuEngine)
    {
        // Require the B2B client to provide their own unique reference!
        $request->validate([
            'network' => 'required|string',
            'plan_id' => 'required|string|exists:data_plans,api_plan_id',
            'phone' => 'required|string|min:10',
            'reference' => 'required|string|max:100' 
        ]);

        $user = auth()->user();
        $plan = DataPlan::where('api_plan_id', $request->plan_id)->firstOrFail();
        $network = Network::findOrFail($plan->network_id);

        $amountToCharge = $this->getUserPrice($user, $plan);

        if (!$user->wallet || $user->wallet->balance < $amountToCharge) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Insufficient wallet balance.',
                'balance' => $user->wallet ? $user->wallet->balance : 0
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Deduct from B2B Wallet
            $user->wallet->balance -= $amountToCharge;
            $user->wallet->save();

            // Fire the Referral Engine (Even B2B purchases pay out commissions!)
            if ($user->referrer) {
                $commission = $amountToCharge * 0.03;
                $referrerWallet = $user->referrer->wallet ?? new \App\Models\Wallet(['user_id' => $user->referrer->id, 'balance' => 0.00]);
                $referrerWallet->balance += $commission;
                $referrerWallet->save();
            }

            // Call Masta Hub
            $response = $vtuEngine->buyData(
                $request->phone,
                $network->name,
                $plan->api_plan_id,
                $request->reference
            );

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data delivered successfully.',
                'data' => [
                    'phone' => $request->phone,
                    'plan' => $plan->name,
                    'amount_charged' => $amountToCharge,
                    'new_balance' => $user->wallet->balance,
                    'reference' => $request->reference
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'failed',
                'message' => 'Provider network error: ' . $e->getMessage(),
                'reference' => $request->reference
            ], 502);
        }
    }

    // 2. ENDPOINT: Check Order Status
    public function status($reference)
    {
        // NOTE: To make this fully operational, we will need to create a `transactions` database table next!
        // For now, this is the structural endpoint for the B2B clients to hit.
        
        return response()->json([
            'status' => 'success',
            'message' => 'Order status fetched.',
            'data' => [
                'reference' => $reference,
                'delivery_status' => 'delivered', // This will eventually be dynamic (pending/delivered/failed)
                'note' => 'Transaction tracking system initialization required.'
            ]
        ], 200);
    }
}