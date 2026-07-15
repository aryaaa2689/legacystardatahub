<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPlan;
use App\Models\Transaction;
use App\Services\VTU\VtuProviderInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function process(Request $request, VtuProviderInterface $vtuEngine)
    {
        // 1. Validate the incoming form data
        $request->validate([
            'network' => 'required',
            'plan_id' => 'required',
            'phone' => 'required|string|max:15',
            'payment_method' => 'required|in:wallet,direct' 
        ]);

        $user = auth()->user();
        $plan = DataPlan::with('network')->where('api_plan_id', $request->plan_id)->firstOrFail();

        // --- DYNAMIC PRICING LOGIC ---
        // Check if the user is an active agent/reseller
        $isAgent = $user->storefront && in_array($user->storefront->status, ['active', 'approved']);
        
        // Agents get the wholesale price. Normal users get the retail price.
        $priceToCharge = $isAgent 
            ? ($plan->reseller_price ?? $plan->base_price) 
            : ($plan->sell_price > 0 ? $plan->sell_price : $plan->base_price);

        // 2. Safety Check: Auto-create wallet if it doesn't exist
        if (!$user->wallet) {
            $user->wallet()->create(['balance' => 0]);
            $user->load('wallet');
        }

        // 3. ROUTE 1: WALLET PAYMENT SYSTEM
        if ($request->payment_method === 'wallet') {
            
            // Check for insufficient funds against their specific price
            if ($user->wallet->balance < $priceToCharge) {
                return back()->with('error', 'Insufficient funds in your wallet. Please top up your wallet or choose direct payment.');
            }

            DB::beginTransaction();

            try {
                // Deduct the dynamic price
                $user->wallet->decrement('balance', $priceToCharge);

                $reference = 'TXN-' . strtoupper(uniqid());
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'reference' => $reference,
                    'type' => 'data_purchase',
                    'amount' => $priceToCharge,
                    'status' => 'pending',
                    'description' => "Processing: {$plan->name} to {$request->phone}" // Standardized for Reseller Hub tracking
                ]);

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                return back()->with('error', 'System error while locking funds. Please try again.');
            }

            // Hit the VTU API Engine
            try {
                $response = $vtuEngine->buyData($request->phone, $plan->network->name, $plan->api_plan_id, $reference);

                $transaction->update([
                    'status' => 'processing',
                    'description' => "Purchased {$plan->name} to {$request->phone}"
                ]);
                
                return back()->with('success', "Success! {$plan->name} is being sent to {$request->phone}.");

            } catch (\Exception $e) {
                Log::error('VTU API Error: ' . $e->getMessage());

                // Keep as processing for manual retry later
                return back()->with('success', "Success! {$plan->name} order received and is currently processing for {$request->phone}.");
            }
        }

        // 4. ROUTE 2: DIRECT PAYMENT SYSTEM (Paystack Gateway)
        if ($request->payment_method === 'direct') {
            
            // Call Paystack API directly (With the Integer Fix!)
            $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
                ->post('https://api.paystack.co/transaction/initialize', [
                    'amount' => (int) round($priceToCharge * 100), // Enforced absolute integer
                    'email' => $user->email,
                    'reference' => 'txn_' . uniqid(),
                    'callback_url' => url('/payment/callback'), 
                    'metadata' => [
                        'plan_id' => $plan->api_plan_id,
                        'phone' => $request->phone,
                        'network' => $plan->network->name,
                        'type' => 'direct_bundle_purchase'
                    ]
                ]);

            if ($response->successful()) {
                return redirect($response->json()['data']['authorization_url']);
            }

            Log::error('Paystack Direct Payment Init Error: ' . $response->body());
            return back()->with('error', 'Could not connect to payment gateway. Please try again later.');
        }
    }
}