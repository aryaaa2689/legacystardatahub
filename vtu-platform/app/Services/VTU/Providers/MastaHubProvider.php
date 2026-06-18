<?php

namespace App\Services\VTU\Providers;

use App\Services\VTU\VtuProviderInterface;
use Illuminate\Support\Facades\Http;
use Exception;

class MastaHubProvider implements VtuProviderInterface
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        // We pull the API key from the .env file
        $this->baseUrl = 'https://mastahubdata.com/api.php';
        $this->apiKey = env('MASTAHUB_API_KEY', 'dummy_key'); 
    }

    public function buyData(string $phone, string $network, string $packageId, string $reference): array
    {
        // 1. Send the exact JSON format Masta Hub expects
        $response = Http::withHeaders([
            'X-API-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl, [
            'action' => 'create_order',
            'network' => strtolower($network), // e.g., 'mtn'
            'package_key' => $packageId,       // e.g., '1gb'
            'recipient_phone' => $phone,
            'external_reference' => $reference,
            // 'callback_url' => url('/api/vtu/webhook') // We will activate this in Phase 5!
        ]);

        // 2. If the API connects successfully, return their response
        if ($response->successful()) {
            return $response->json();
        }

        // 3. If Masta Hub's server crashes, throw an error safely
        throw new Exception('Masta Hub API Error: ' . $response->body());
    }
}