<?php

namespace App\Services\VTU\Providers;

use Illuminate\Support\Facades\Http;
use Exception;
use App\Services\VTU\VtuProviderInterface;

class Refer2BundleService implements VtuProviderInterface
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = env('REFER2BUNDLE_API_URL', 'https://refer2bundle.com/api/v1');
        $this->apiKey = env('REFER2BUNDLE_API_KEY');
    }

    /**
     * 1. Core Checkout Method
     * Maps your platform's variables to Refer2Bundle's endpoints
     */
    public function buyData($phone, $network, $planId, $reference)
    {
        // 1. Format Network
        $formattedNetwork = strtoupper($network);
        if ($formattedNetwork === 'AIRTELTIGO') {
            $formattedNetwork = 'AT';
        }

        // 2. Format Plan ID perfectly as expected by the API (e.g., "1GB", "500MB")
        $formattedPlan = str_replace(' ', '', strtoupper($planId));

        // 3. BULLETPROOF SANITIZE Phone Number (Force 024xxxxxxx format)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone); 
        
        if (str_starts_with($cleanPhone, '233') && strlen($cleanPhone) === 12) {
            $cleanPhone = '0' . substr($cleanPhone, 3);
        } elseif (strlen($cleanPhone) === 9) {
            $cleanPhone = '0' . $cleanPhone; 
        }

        if (strlen($cleanPhone) > 10) {
            $cleanPhone = substr($cleanPhone, 0, 10);
        }

        // 4. Send POST request (Now including the reference and rtrim safety!)
        $response = Http::withHeaders([
            'X-API-KEY' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post(rtrim($this->baseUrl, '/') . '/order', [
            'network' => $formattedNetwork,
            'data_plan' => $formattedPlan, 
            'beneficiary' => $cleanPhone,
            'reference' => $reference, // THE FIX: Passing the TXN ID to Refer2Bundle
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        // Ultimate Error Tracker
        throw new Exception("Refer2Bundle Error (Net: {$formattedNetwork} | Plan: '{$formattedPlan}' | Phone: {$cleanPhone}): " . $response->body());
    }

    /**
     * 2. Package Importer Fetcher Method
     */
    public function getPackages($network)
    {
        $formattedNetwork = strtoupper($network);
        if ($formattedNetwork === 'AIRTELTIGO') {
            $formattedNetwork = 'AT';
        }

        $response = Http::withHeaders([
            'X-API-KEY' => $this->apiKey,
            'Accept' => 'application/json',
        ])->get(rtrim($this->baseUrl, '/') . '/bundles', [
            'network' => $formattedNetwork
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [];
    }

    /**
     * 3. Order Status Checker
     */
    public function checkOrderStatus($reference)
    {
        // Added rtrim to prevent double-slashes in the URL
        $url = rtrim($this->baseUrl, '/') . '/order-status';

        $response = Http::withHeaders([
            'X-API-KEY' => $this->apiKey,
            'Accept' => 'application/json',
        ])->get($url, [
            'reference' => $reference
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        throw new Exception('Status Check Error: ' . $response->body());
    }
}