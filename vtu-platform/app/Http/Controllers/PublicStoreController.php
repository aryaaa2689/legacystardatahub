<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Storefront;
use App\Models\DataPlan;
use App\Models\StorefrontPrice;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
use App\Services\VTU\VtuProviderInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // <-- ADDED AUTH FACADE

class PublicStoreController extends Controller
{
    public function show($slug)
    {
        $store = Storefront::where('slug', $slug)->whereIn('status', ['active', 'approved'])->firstOrFail();

        $plans = DataPlan::with('network')->where('is_active', true)->get()->map(function($plan) use ($store) {
            $customPricing = StorefrontPrice::where('storefront_id', $store->id)
                                            ->where('data_plan_id', $plan->id)
                                            ->first();
            
            // Filter out plans the reseller has toggled off
            if ($customPricing && !$customPricing->is_active) {
                return null;
            }

            $plan->display_price = $customPricing && $customPricing->custom_price 
                ? $customPricing->custom_price 
                : ($plan->reseller_price ?? $plan->base_price);
                
            return $plan;
        })->filter();

        return view('public-store', compact('store', 'plans'));
    }

    // Initialize Paystack for the Customer/Guest
    public function checkout(Request $request, $slug)
    {
        $request->validate([
            'plan_id' => 'required|exists:data_plans,id',
            'phone' => 'required|string|min:10',
            'email' => 'required|email' 
        ]);

        $store = Storefront::where('slug', $slug)->whereIn('status', ['active', 'approved'])->firstOrFail();
        $plan = DataPlan::findOrFail($request->plan_id);

        // 1. Calculate Prices & Profit
        $customPricing = StorefrontPrice::where('storefront_id', $store->id)->where('data_plan_id', $plan->id)->first();
        $sellingPrice = $customPricing && $customPricing->custom_price 
            ? $customPricing->custom_price 
            : ($plan->reseller_price ?? $plan->base_price);
        
        $wholesaleCost = $plan->reseller_price ?? $plan->base_price;
        $profit = $sellingPrice - $wholesaleCost;

        // 2. Add the 3% Gateway Fee
        $fee = $sellingPrice * 0.03;
        $totalToCharge = $sellingPrice + $fee;
        
        $reference = 'STORE-' . strtoupper(uniqid());

        // 3. Send to Paystack with Hidden Metadata
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))->post('https://api.paystack.co/transaction/initialize', [
            'amount' => (int) round($totalToCharge * 100), // Enforced absolute integer
            'email' => $request->email,
            'reference' => $reference,
            'callback_url' => route('store.callback'),
            'metadata' => [
                'store_id' => $store->id,
                'plan_id' => $plan->id,
                'phone' => $request->phone,
                'profit' => $profit,
                // LINK THE CURRENTLY LOGGED IN STORE CUSTOMER (If they exist)
                'store_customer_id' => Auth::guard('store_customer')->id() 
            ]
        ]);

        if ($response->successful()) {
            return redirect($response->json('data.authorization_url'));
        }

        return back()->with('error', 'Could not connect to payment gateway.');
    }

    // Verify Payment and Split Revenue
    public function callback(Request $request, VtuProviderInterface $vtuEngine)
    {
        $reference = $request->query('reference');
        if (!$reference) return redirect('/')->with('error', 'Payment reference missing.');

        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->successful() && $response->json('data.status') === 'success') {
            $metadata = $response->json('data.metadata');
            
            $store = Storefront::find($metadata['store_id']);
            $plan = DataPlan::find($metadata['plan_id']);
            $network = $plan->network;
            $phone = $metadata['phone'];
            $profit = (float) $metadata['profit'];
            
            // Recalculate selling price for the ledger
            $wholesaleCost = $plan->reseller_price ?? $plan->base_price;
            $sellingPrice = $wholesaleCost + $profit;
            
            // Prevent duplicate processing on page refresh
            if (Transaction::where('reference', $reference)->exists()) {
                return redirect("/store/{$store->slug}")->with('success', 'Payment already processed!');
            }

            // 1. Lock in the Data Purchase Order FIRST
            $orderTransaction = Transaction::create([
                'user_id' => $store->user_id,
                // GRAB THE CUSTOMER ID FROM METADATA SO IT SHOWS ON THEIR DASHBOARD
                'store_customer_id' => $metadata['store_customer_id'] ?? null, 
                'reference' => $reference,
                'type' => 'data_purchase',
                'amount' => $sellingPrice,
                'status' => 'processing', 
                'description' => "Processing: {$plan->name} to {$phone}" 
            ]);

            try {
                // 2. Deliver the Data via the VTU Engine
                $vtuResponse = $vtuEngine->buyData($phone, $network->name, $plan->api_plan_id, $reference);
                
                // If API succeeds, mark the main order as processing
                $orderTransaction->update([
                    'status' => 'processing',
                    'description' => "Purchased {$plan->name} to {$phone}" 
                ]);

                // 3. REVENUE SPLIT: Only pay the Reseller upfront if the API delivery succeeds.
                if ($profit > 0) {
                    $resellerWallet = $store->user->wallet ?? $store->user->wallet()->create(['balance' => 0]);
                    $resellerWallet->increment('balance', $profit);

                    // Log the profit separately so the reseller's ledger makes sense
                    Transaction::create([
                        'user_id' => $store->user_id,
                        'reference' => 'PRF-' . strtoupper(uniqid()),
                        'type' => 'reseller_profit',
                        'amount' => $profit,
                        'status' => 'successful',
                        'description' => "Profit from Store Sale: {$plan->name}"
                    ]);
                }

                return redirect("/store/{$store->slug}")->with('success', "Payment successful! {$plan->name} has been sent to {$phone}.");

            } catch (\Exception $e) {
                Log::error('Storefront VTU Failed: ' . $e->getMessage());

                // If API fails, keep order as processing so you can resend it later from Admin Ledger
                return redirect("/store/{$store->slug}")->with('success', "Payment successful! {$plan->name} is currently processing for {$phone}.");
            }
        }

        return redirect('/')->with('error', 'Payment failed or was canceled.');
    }

    public function loginForm($slug)
    {
        $store = \App\Models\Storefront::where('slug', $slug)->firstOrFail();
        return view('storefront.auth.login', compact('store'));
    }

    public function registerForm($slug)
    {
        $store = \App\Models\Storefront::where('slug', $slug)->firstOrFail();
        return view('storefront.auth.register', compact('store'));
    }
}