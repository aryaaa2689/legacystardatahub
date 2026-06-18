<?php

namespace App\Services\VTU\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\VTU\VtuProviderInterface;

class MasterNetProvider implements VtuProviderInterface
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = env('MASTAHUB_API_KEY'); 
        $this->baseUrl = 'https://www.masternetdatahub.com/api/v1';
    }

    /**
     * Required by VtuProviderInterface: Fetches packages for the Admin Sync.
     */
    public function getPackages($networkName)
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'Accept' => 'application/json',
        ])->get("{$this->baseUrl}/offers");

        if (!$response->successful()) {
            return ['data' => []];
        }

        $allOffers = $response->json();
        $formatted = [];

        // Logic: Filter MasterNet offers by network name and format for AdminController
        foreach ($allOffers as $offer) {
            if (strcasecmp($offer['network'] ?? '', $networkName) === 0) {
                foreach ($offer['volumes'] as $vol) {
                    $formatted[] = [
                        'package_key' => (string) $vol['volume'], 
                        'display_name' => $offer['name'] . ' ' . $vol['volume'] . 'GB',
                        'price' => $vol['price']
                    ];
                }
            }
        }

        return ['data' => $formatted];
    }

    public function buyData($phone, $networkName, $planId, $reference)
    {
        $networkSlug = strtolower(str_replace(' ', '', $networkName));
        if ($networkSlug === 'vodafone') $networkSlug = 'telecel';
        if (in_array($networkSlug, ['at', 'tigo', 'airtel'])) $networkSlug = 'airteltigo';
        
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/order/{$networkSlug}", [
            'type' => 'single',
            'volume' => (string) $planId, 
            'phone' => $phone,
            'offerSlug' => "{$networkSlug}_data_bundle",
            'webhookUrl' => url('/api/webhooks/masternet'),
            'metadata' => [
                'idempotencyKey' => $reference
            ]
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('MasterNet API Error:', ['status' => $response->status(), 'response' => $response->body()]);
        throw new \Exception('Failed to process order via MasterNet DataHub');
    }

    public function checkStatus($identifier)
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'Accept' => 'application/json',
        ])->get("{$this->baseUrl}/order/status/{$identifier}");

        return $response->successful() ? $response->json() : null;
    }
}