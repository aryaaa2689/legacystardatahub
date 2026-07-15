<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WebhookController extends Controller
{
    public function handleBossuWebhook(Request $request)
    {
        Log::info('Bossu Webhook Received:', $request->all());

        $incomingKey = $request->header('X-API-Key') ?? $request->input('api_key');
        if ($incomingKey && $incomingKey !== env('BOSSU_API_KEY')) {
            Log::warning('Unauthorized Webhook Attempt Detected.');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $reference = $request->input('external_reference') ?? $request->input('reference');
        $status = strtolower($request->input('status'));

        if (!$reference || !$status) {
            return response()->json(['error' => 'Invalid Payload'], 400);
        }

        $transaction = Transaction::where('reference', $reference)->first();

        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        if ($transaction->status !== 'pending') {
            return response()->json(['message' => 'Transaction already processed'], 200);
        }

        if ($status === 'successful' || $status === 'success') {
            $transaction->update(['status' => 'successful']);
            Log::info("Transaction {$reference} marked as SUCCESSFUL.");
        } 
        elseif ($status === 'failed' || $status === 'error' || $status === 'reversed') {
            $transaction->update(['status' => 'failed']);
            
            $user = $transaction->user;
            if ($user && $user->wallet) {
                $user->wallet->increment('balance', $transaction->amount);
                
                Transaction::create([
                    'user_id' => $user->id,
                    'reference' => 'REF-' . strtoupper(uniqid()),
                    'type' => 'deposit',
                    'amount' => $transaction->amount,
                    'status' => 'successful',
                    'description' => "Auto-Refund: Failed Data Purchase ({$reference})",
                ]);
                Log::info("REFUND ISSUED: GHS {$transaction->amount} to User {$user->name} for {$reference}.");
            }
        }

        return response()->json(['message' => 'Webhook Processed Successfully'], 200);
    }

    public function importRefer2BundlePackages()
    {
        // 1. EXACT match to Refer2Bundle's database strings
        $networksToFetch = ['MTN', 'Express(MTN)', 'Telecel', 'Airteltigo'];
        $syncCount = 0;

        foreach ($networksToFetch as $networkKey) {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'X-API-KEY' => env('REFER2BUNDLE_API_KEY'),
                'Accept' => 'application/json',
            ])->get(env('REFER2BUNDLE_API_URL', 'https://refer2bundle.com/api/v1') . '/bundles', [
                'network' => $networkKey
            ]);

            // =========================================================
            // TEMPORARY DEBUG CHEAT CODE (We will remove this later)
            // =========================================================
            dd($response->json()); 
            // =========================================================

            if ($response->successful()) {
                $packages = $response->json();
                $bundleList = $packages['data'] ?? $packages;

                // 2. Flatten the nested array structure shown in the logs
                $itemsToProcess = [];
                if (is_array($bundleList)) {
                    foreach ($bundleList as $item) {
                        if (is_array($item)) {
                            // Check if it's a direct bundle object
                            if (isset($item['bundle_id']) || isset($item['plan_name'])) {
                                $itemsToProcess[] = $item;
                            } 
                            // Check if it's a nested array of bundles (e.g., [ [{...}, {...}] ])
                            elseif (isset($item[0]) && is_array($item[0])) {
                                foreach ($item as $subItem) {
                                    if (is_array($subItem)) {
                                        $itemsToProcess[] = $subItem;
                                    }
                                }
                            }
                        }
                    }
                }

                // 3. Process the flattened list
                foreach ($itemsToProcess as $package) {
                    $networkId = null;
                    if ($networkKey === 'MTN' || $networkKey === 'Express(MTN)') $networkId = 1;
                    if ($networkKey === 'Telecel') $networkId = 2;
                    if ($networkKey === 'Airteltigo') $networkId = 3;

                    // 4. Target the exact keys from your laravel.log
                    $apiPlanId = $package['bundle_id'] ?? null;
                    $name = $package['plan_name'] ?? 'Data Plan';
                    $price = $package['price'] ?? 0;
                    
                    if ($networkId && $apiPlanId !== null) {
                        // ... inside the foreach loop
                        \App\Models\DataPlan::updateOrCreate(
                            [
                                'network_id' => $networkId,
                                'api_plan_id' => (string) $apiPlanId
                            ],
                            [
                                'name' => $networkKey . ' ' . $name,
                                // Removed 'volume' => $volume, here
                                'base_price' => $price,
                                'sell_price' => $price * 1.10,
                                'agent_price' => $price * 1.05,
                                'reseller_price' => $price * 1.02,
                                'is_active' => true,
                            ]
                        );
                        $syncCount++;
                    }
                }
            }
        }

        if ($syncCount > 0) {
            return back()->with('success', "Successfully synchronized {$syncCount} Refer2Bundle plans!");
        }

        return back()->with('error', 'Connected to Refer2Bundle, but no plans were saved. Check storage/logs/laravel.log to see their exact JSON structure.');
    }
    
    public function importBossuPackages()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('BOSSU_API_KEY'),
            'Accept' => 'application/json',
        ])->get(env('BOSSU_API_URL') . '/api/data');

        if ($response->successful()) {
            $packages = $response->json();

            if (!isset($packages['data'])) {
                return back()->with('error', 'Unexpected API response format from Bossu.');
            }

            foreach ($packages['data'] as $package) {
                $networkName = strtolower($package['network'] ?? '');
                $networkId = null;

                if (str_contains($networkName, 'mtn')) {
                    $networkId = 1;
                } elseif (str_contains($networkName, 'vodafone') || str_contains($networkName, 'telecel')) {
                    $networkId = 2;
                } elseif (str_contains($networkName, 'airteltigo') || str_contains($networkName, 'tigo') || str_contains($networkName, 'airtel') || $networkName === 'at') {
                    $networkId = 3;
                }

                if ($networkId) {
                    \App\Models\DataPackage::updateOrCreate(
                        [
                            'provider_package_id' => $package['id'], 
                            'provider' => 'bossu'
                        ],
                        [
                            'network_id' => $networkId,
                            'name' => $package['plan_name'] ?? 'Unknown Plan',
                            'volume' => $package['volume'] ?? '',
                            'price' => $package['price'] ?? 0,
                            'is_active' => true,
                        ]
                    );
                }
            }
            
            return back()->with('success', 'Bossu packages imported successfully. Telecel and AT included!');
        }
        
        return back()->with('error', 'Failed to connect to Bossu API.');
    }

    public function importMasterNetPackages()
    {
        $response = Http::withHeaders([
            'x-api-key' => env('MASTAHUB_API_KEY'),
            'Accept' => 'application/json',
        ])->get('https://www.masternetdatahub.com/api/v1/offers');

        if ($response->successful()) {
            $offers = $response->json();
            $packages = $offers['data'] ?? $offers; 

            foreach ($packages as $package) {
                $networkName = strtolower($package['network'] ?? '');
                $networkId = null;

                if (str_contains($networkName, 'mtn')) {
                    $networkId = 1;
                } elseif (str_contains($networkName, 'telecel') || str_contains($networkName, 'vodafone')) {
                    $networkId = 2;
                } elseif (str_contains($networkName, 'airteltigo') || $networkName === 'at') {
                    $networkId = 3;
                }

                if ($networkId) {
                    foreach ($package['volumes'] ?? [] as $volumeOption) {
                        \App\Models\DataPlan::updateOrCreate(
                            [
                                'api_plan_id' => $volumeOption['volume'], 
                                'network_id' => $networkId
                            ],
                            [
                                'name' => $package['name'] . ' - ' . $volumeOption['volume'] . 'GB',
                                'volume' => $volumeOption['volume'],
                                'sell_price' => $volumeOption['price'] ?? 0,
                                'is_active' => true,
                            ]
                        );
                    }
                }
            }
            
            return back()->with('success', 'MasterNet packages synchronized successfully!');
        }
        
        return back()->with('error', 'Failed to connect to MasterNet API.');
    }
}