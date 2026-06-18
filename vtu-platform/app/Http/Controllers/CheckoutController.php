<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPlan;
use App\Models\Transaction;
use App\Services\VTU\VtuProviderInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function process(Request $request, VtuProviderInterface $vtuEngine)
    {
        // 1. Validate the incoming form data
        $request->validate([
            'network' => 'required',
            'plan_id' => 'required',
            'phone' => 'required|string|max:15',
            'payment_method' => 'required|in:wallet,direct' // Enforce a valid selection
        ]);

        $user = auth()->user();
        $plan = DataPlan::with('network')->where('api_plan_id', $request->plan_id)->firstOrFail();

        // 2. Safety Check: Auto-create wallet if it doesn't exist to prevent "property on null" errors
        if (!$user->wallet) {
            $user->wallet()->create(['balance' => 0]);
            $user->load('wallet'); // Refresh user data layer
        }

        // 3. ROUTE 1: WALLET PAYMENT SYSTEM
        if ($request->payment_method === 'wallet') {
            
            // Check for insufficient funds
            if ($user->wallet->balance < $plan->sell_price) {
                return back()->with('error', 'Insufficient funds in your wallet. Please top up your wallet or choose direct payment.');
            }

            // Begin Database Transaction (Lock the money)
            DB::beginTransaction();

            try {
                // Deduct the money instantly
                $user->wallet->decrement('balance', $plan->sell_price);

                // Create a 'pending' transaction in the Master Ledger
                $reference = 'TXN-' . strtoupper(uniqid());
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'reference' => $reference,
                    'type' => 'data_purchase',
                    'amount' => $plan->sell_price,
                    'status' => 'pending',
                    'description' => "Purchased {$plan->name} for {$request->phone} (Via Wallet)"
                ]);

                // Lock it in the database so the money is officially held
                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'System error while locking funds. Please try again.');
            }

            // Hit the VTU API Engine (Bossu Data Hub / Masta Hub)
            try {
                $response = $vtuEngine->buyData($request->phone, $plan->network->name, $plan->api_plan_id, $reference);

                // If we reach here, the API accepted it
                $transaction->update(['status' => 'successful']);
                
                return back()->with('success', "Success! {$plan->name} is being sent to {$request->phone}.");

            } catch (\Exception $e) {
                Log::error('VTU API Error: ' . $e->getMessage());

                // ASYNC FULFILLMENT: Keep the funds locked, mark as processing, show success screen!
                $transaction->update([
                    'status' => 'processing',
                    'description' => "Processing: {$plan->name} to {$request->phone}"
                ]);

                return back()->with('success', "Success! {$plan->name} order received and is currently processing for {$request->phone}.");
            }
        }

        // 4. ROUTE 2: DIRECT PAYMENT SYSTEM (e.g Paystack Gateway redirection)
        if ($request->payment_method === 'direct') {
            
            // Generate temporary payment details to parse down to your payment initialization route
            return redirect()->route('pay', [
                'amount' => $plan->sell_price,
                'email' => $user->email,
                'metadata' => json_encode([
                    'plan_id' => $plan->api_plan_id,
                    'phone' => $request->phone,
                    'network' => $plan->network->name,
                    'type' => 'direct_bundle_purchase'
                ])
            ]);
        }
    }
}