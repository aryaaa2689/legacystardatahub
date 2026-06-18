<?php

namespace App\Services\VTU\Providers;

use Illuminate\Support\Facades\Http;
use Exception;
use App\Services\VTU\VtuProviderInterface; // <-- Added this so it finds the interface!

class BossuDataHubProvider implements VtuProviderInterface
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = env('BOSSU_API_URL', 'https://bossudatahub.com/api.php'); 
        $this->apiKey = env('BOSSU_API_KEY');
    }

    // 1. Core Checkout Method
    public function buyData($phone, $network, $planId, $reference)
    {
        $response = Http::withHeaders([
            'X-API-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl, [
            'action' => 'create_order',
            'network' => strtolower($network),
            'package_key' => $planId,
            'recipient_phone' => $phone,
            'external_reference' => $reference,
            // 'callback_url' => url('/webhook/bossu') -> We will activate this in Phase 5!
        ]);

        if ($response->successful() && isset($response['status']) && $response['status'] !== 'error') {
            return $response->json();
        }

        throw new Exception('Bossu Data Hub Error: ' . $response->body());
    }

    // 2. New Package Importer Method
    public function getPackages($network)
    {
        $response = Http::withHeaders([
            'X-API-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl, [
            'action' => 'packages',
            'network' => strtolower($network)
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [];
    }
}