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
    public function index(Request $request)
    {
        $user = auth()->user();
        $storefront = $user->storefront;
        $plans = [];
        
        $storeEarnings = 0;
        $storeOrdersTable = collect();
        $totalStoreOrdersCount = 0;
        
        $filter = $request->query('filter', 'all');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        if ($storefront && in_array($storefront->status, ['active', 'approved'])) {
            $plans = DataPlan::with(['network'])->where('is_active', true)->get()->map(function($plan) use ($storefront) {
                $customPricing = StorefrontPrice::where('storefront_id', $storefront->id)
                                                ->where('data_plan_id', $plan->id)
                                                ->first();
                
                $plan->custom_price = $customPricing ? $customPricing->custom_price : null;
                $plan->is_store_active = $customPricing ? $customPricing->is_active : true; 
                
                return $plan;
            });

            // ORDERS: Pull actual customer data purchases to track Processing/Successful status
            $ordersQuery = $user->transactions()->where('type', 'data_purchase')->where('reference', 'LIKE', 'STORE-%');

            if ($filter === 'today') {
                $ordersQuery->whereDate('created_at', \Carbon\Carbon::today());
            } elseif ($filter === 'yesterday') {
                $ordersQuery->whereDate('created_at', \Carbon\Carbon::yesterday());
            } elseif ($filter === '7days') {
                $ordersQuery->where('created_at', '>=', \Carbon\Carbon::now()->subDays(7));
            } elseif ($filter === 'month') {
                $ordersQuery->whereMonth('created_at', \Carbon\Carbon::now()->month);
            } elseif ($filter === 'custom' && $startDate && $endDate) {
                $ordersQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            }

            $totalStoreOrdersCount = $ordersQuery->count() ?? 0;

            // Map the profit yield dynamically & calculate total earnings accurately
            $allOrders = $ordersQuery->latest()->get()->map(function($order) use ($storefront, &$storeEarnings) {
                $order->yield_amount = 0;
                
                // Extract package name safely ignoring complex names with "for" or "to"
                if (preg_match('/(?:Purchased|Processing:)\s+(.*?)\s+(?:for|to)\s+(\d{9,})/', $order->description, $matches)) {
                    $planName = trim($matches[1]);
                    $plan = DataPlan::where('name', $planName)->first();
                    
                    if ($plan) {
                        $customPricing = StorefrontPrice::where('storefront_id', $storefront->id)
                                                        ->where('data_plan_id', $plan->id)
                                                        ->first();
                        
                        $wholesaleCost = $plan->reseller_price ?? $plan->base_price;
                        
                        // Enforce custom price only if it exists and is greater than 0
                        $sellingPrice = ($customPricing && $customPricing->custom_price > 0) 
                                        ? $customPricing->custom_price 
                                        : $wholesaleCost;
                                        
                        $yield = max(0, $sellingPrice - $wholesaleCost);
                        $order->setAttribute('yield_amount', $yield);
                        
                        // Accurately sum earnings only for settled orders
                        if (strtolower($order->status) === 'successful' || strtolower($order->status) === 'settled') {
                            $storeEarnings += $yield;
                        }
                    }
                }
                return $order;
            });

            // Pass only the latest 10 to the UI table to keep the page fast
            $storeOrdersTable = $allOrders->take(10);
        }

        return view('reseller-hub', [
            'storefront' => $storefront,
            'plans' => $plans,
            'filter' => $filter,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'storeEarnings' => $storeEarnings,
            'storeOrders' => $storeOrdersTable,
            'totalStoreOrdersCount' => $totalStoreOrdersCount
        ]);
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

        if (!$storefront || !in_array($storefront->status, ['active', 'approved'])) {
            return back()->with('error', 'Unauthorized action.');
        }

        $storefront->update([
            'whatsapp_number' => $request->whatsapp_number
        ]);

        $prices = $request->input('prices', []);
        $activePlans = $request->input('active_plans', []); 

        foreach ($prices as $planId => $customPrice) {
            if ($customPrice) {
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
        $store = Storefront::where('slug', $slug)->whereIn('status', ['active', 'approved'])->firstOrFail();

        $plans = DataPlan::with('network')->where('is_active', true)->get()->map(function($plan) use ($store) {
            $customPricing = StorefrontPrice::where('storefront_id', $store->id)
                                            ->where('data_plan_id', $plan->id)
                                            ->first();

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
}