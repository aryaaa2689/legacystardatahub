<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Storefront;
use App\Models\DataPlan;
use App\Models\StorefrontPrice;
use Illuminate\Support\Str;

class StorefrontController extends Controller
{
    // 1. Show the Reseller Hub dashboard
    public function index()
    {
        $storefront = auth()->user()->storefront;
        $plans = [];

        // FIXED: Now checks for both 'active' and 'approved'
        if ($storefront && in_array($storefront->status, ['active', 'approved'])) {
            $plans = DataPlan::with(['network'])->where('is_active', true)->get()->map(function($plan) use ($storefront) {
                // Find if the reseller has set a custom price for this plan
                $customPricing = StorefrontPrice::where('storefront_id', $storefront->id)
                                                ->where('data_plan_id', $plan->id)
                                                ->first();
                
                $plan->custom_price = $customPricing ? $customPricing->custom_price : null;
                // Determine if the reseller has toggled this plan off (default is true)
                $plan->is_store_active = $customPricing ? $customPricing->is_active : true; 
                
                return $plan;
            });
        }

        return view('reseller-hub', compact('storefront', 'plans'));
    }

    // 2. Process the storefront application
    public function apply(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'slug' => 'required|string|alpha_dash|max:50|unique:storefronts,slug',
        ]);

        Storefront::create([
            'user_id' => auth()->id(),
            'store_name' => $request->store_name,
            'slug' => Str::slug($request->slug),
            'status' => 'pending',
        ]);

        return redirect()->route('reseller-hub')->with('success', 'Your storefront application has been submitted! Please wait for Admin approval.');
    }

    // 3. Save custom prices and settings for the storefront
    public function savePrices(Request $request)
    {
        $storefront = auth()->user()->storefront;

        // FIXED: Check for both active and approved
        if (!$storefront || !in_array($storefront->status, ['active', 'approved'])) {
            return back()->with('error', 'Unauthorized action.');
        }

        // 1. Save the WhatsApp Number
        $storefront->update([
            'whatsapp_number' => $request->whatsapp_number
        ]);

        $prices = $request->input('prices', []);
        $activePlans = $request->input('active_plans', []); // Captures the toggle switches

        // 2. Save Custom Prices and Active Status
        foreach ($prices as $planId => $customPrice) {
            if ($customPrice) {
                // If the checkbox was checked, it will be in the array. Otherwise, it's false.
                $isActive = isset($activePlans[$planId]) ? true : false;

                StorefrontPrice::updateOrCreate(
                    ['storefront_id' => $storefront->id, 'data_plan_id' => $planId],
                    [
                        'custom_price' => $customPrice,
                        'is_active' => $isActive
                    ]
                );
            }
        }

        return back()->with('success', 'Storefront settings and pricing updated successfully!');
    }

    // 4. Show the Public Storefront to Customers
    public function showPublicStore($slug)
    {
        // Find the store by slug. Must be active or approved.
        $store = Storefront::where('slug', $slug)->whereIn('status', ['active', 'approved'])->firstOrFail();

        // Fetch active data plans and map the reseller's custom prices
        $plans = DataPlan::with('network')->where('is_active', true)->get()->map(function($plan) use ($store) {
            
            $customPricing = StorefrontPrice::where('storefront_id', $store->id)
                                            ->where('data_plan_id', $plan->id)
                                            ->first();

            // If the reseller toggled this specific plan OFF, skip it
            if ($customPricing && !$customPricing->is_active) {
                return null;
            }

            // Calculate what price the customer should see
            $plan->display_price = $customPricing && $customPricing->custom_price 
                ? $customPricing->custom_price 
                : ($plan->reseller_price ?? $plan->base_price);

            return $plan;
        })->filter(); // This removes the null (inactive) plans from the list

        // FIXED: Pointing exactly to public-store.blade.php
        return view('public-store', compact('store', 'plans')); 
    }
}