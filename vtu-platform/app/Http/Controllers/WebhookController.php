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
        // 1. Log the raw incoming data so you can debug it later if needed
        Log::info('Bossu Webhook Received:', $request->all());

        // 2. Security Check (Ensure the request is actually from Bossu)
        // Most providers send your API key back in the header or payload to prove it's them.
        // Adjust this depending on Bossu's exact webhook documentation.
        $incomingKey = $request->header('X-API-Key') ?? $request->input('api_key');
        if ($incomingKey && $incomingKey !== env('BOSSU_API_KEY')) {
            Log::warning('Unauthorized Webhook Attempt Detected.');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // 3. Extract the reference and status from Bossu's payload
        // Note: Bossu might use 'external_reference', 'ref', or 'reference'. 
        $reference = $request->input('external_reference') ?? $request->input('reference');
        $status = strtolower($request->input('status')); // e.g., 'successful', 'failed'

        if (!$reference || !$status) {
            return response()->json(['error' => 'Invalid Payload'], 400);
        }

        // 4. Find the transaction in your Master Ledger
        $transaction = Transaction::where('reference', $reference)->first();

        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        // 5. Stop if we already processed this (prevents double-refunding)
        if ($transaction->status !== 'pending') {
            return response()->json(['message' => 'Transaction already processed'], 200);
        }

        // 6. Handle the Status Update
        if ($status === 'successful' || $status === 'success') {
            // Mark as success. The user already paid, so no money moves here.
            $transaction->update(['status' => 'successful']);
            Log::info("Transaction {$reference} marked as SUCCESSFUL.");
        } 
        elseif ($status === 'failed' || $status === 'error' || $status === 'reversed') {
            // Mark as failed
            $transaction->update(['status' => 'failed']);
            
            // AUTOMATIC REFUND SYSTEM
            $user = $transaction->user;
            if ($user && $user->wallet) {
                // 1. Give the money back
                $user->wallet->increment('balance', $transaction->amount);
                
                // 2. Record the refund in the ledger so the math stays perfect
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

        // 7. Tell Bossu "200 OK" so they know we got the message and they stop retrying
        return response()->json(['message' => 'Webhook Processed Successfully'], 200);
    }

    public function importBossuPackages()
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('BOSSU_API_KEY'),
            'Accept' => 'application/json',
        ])->get(env('BOSSU_API_URL') . '/api/data');

        if ($response->successful()) {
            $packages = $response->json();

            // Check if the API returned the data array
            if (!isset($packages['data'])) {
                return back()->with('error', 'Unexpected API response format from Bossu.');
            }

            foreach ($packages['data'] as $package) {
                // Normalize the network name for easier matching
                $networkName = strtolower($package['network'] ?? '');
                $networkId = null;

                // Bulletproof Matching Engine (Handles old names, new names, and abbreviations)
                if (str_contains($networkName, 'mtn')) {
                    $networkId = 1;
                } elseif (str_contains($networkName, 'vodafone') || str_contains($networkName, 'telecel')) {
                    $networkId = 2;
                } elseif (str_contains($networkName, 'airteltigo') || str_contains($networkName, 'tigo') || str_contains($networkName, 'airtel') || $networkName === 'at') {
                    $networkId = 3;
                }

                // Only save if we successfully matched it to a local Network ID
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

            // Depending on how MasterNet structures their JSON array (e.g., $offers['data'] or just $offers)
            $packages = $offers['data'] ?? $offers; 

            foreach ($packages as $package) {
                // Determine the network ID locally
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
                    // Loop through the available volumes for this offer
                    foreach ($package['volumes'] ?? [] as $volumeOption) {
                        \App\Models\DataPlan::updateOrCreate(
                            [
                                // Save the volume as the api_plan_id so the Provider class can use it
                                'api_plan_id' => $volumeOption['volume'], 
                                'network_id' => $networkId
                            ],
                            [
                                'name' => $package['name'] . ' - ' . $volumeOption['volume'] . 'GB',
                                'volume' => $volumeOption['volume'],
                                'sell_price' => $volumeOption['price'] ?? 0, // Adjust mapping based on exact JSON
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