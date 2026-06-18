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

    // Initialize Paystack for the Guest Customer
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
            'callback_url' => route('store.callback'), // Using the exact route helper like your Guest controller
            'metadata' => [
                'store_id' => $store->id,
                'plan_id' => $plan->id,
                'phone' => $request->phone,
                'profit' => $profit
            ]
        ]);

        // FIXED: Using $response->json() just like the working GuestCheckoutController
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

        // FIXED: Replaced array access with json() method for complete safety
        if ($response->successful() && $response->json('data.status') === 'success') {
            $metadata = $response->json('data.metadata');
            
            $store = Storefront::find($metadata['store_id']);
            $plan = DataPlan::find($metadata['plan_id']);
            $network = $plan->network;
            $phone = $metadata['phone'];
            $profit = $metadata['profit'];
            
            // Prevent duplicate processing on page refresh
            if (Transaction::where('reference', $reference)->exists()) {
                return redirect("/store/{$store->slug}")->with('success', 'Payment already processed!');
            }

            try {
                // 1. Deliver the Data via the VTU Engine
                $vtuResponse = $vtuEngine->buyData($phone, $network->name, $plan->api_plan_id, $reference);
                
                // 2. REVENUE SPLIT: Give the Reseller their profit
                if ($profit > 0) {
                    $resellerWallet = $store->user->wallet;
                    if (!$resellerWallet) {
                        $resellerWallet = new \App\Models\Wallet(['user_id' => $store->user->id, 'balance' => 0]);
                    }
                    $resellerWallet->balance += $profit;
                    $resellerWallet->save();

                    Transaction::create([
                        'user_id' => $store->user_id,
                        'reference' => $reference,
                        'type' => 'reseller_profit',
                        'amount' => $profit,
                        'status' => 'successful',
                        'description' => "Store Sale: {$plan->name} to {$phone}"
                    ]);
                }

                return redirect("/store/{$store->slug}")->with('success', "Payment successful! {$plan->name} has been sent to {$phone}.");

            } catch (\Exception $e) {
                Log::error('Storefront VTU Failed: ' . $e->getMessage());

                // Log the processing transaction so the Admin can resend it
                Transaction::create([
                    'user_id' => $store->user_id,
                    'reference' => $reference,
                    'type' => 'reseller_profit',
                    'amount' => $profit,
                    'status' => 'processing',
                    'description' => "Processing: {$plan->name} to {$phone}"
                ]);

                // Mask error from customer
                return redirect("/store/{$store->slug}")->with('success', "Payment successful! {$plan->name} is currently processing for {$phone}.");
            }
        }

        return redirect('/')->with('error', 'Payment failed or was canceled.');
    }
}