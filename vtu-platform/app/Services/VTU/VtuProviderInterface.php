<?php

namespace App\Services\VTU;

interface VtuProviderInterface
{
    /**
     * Process a data purchase.
     */
    public function buyData($phone, $network, $planId, $reference);

    /**
     * Fetch available packages from the provider.
     */
    public function getPackages($network);

    public function checkOrderStatus($reference);
}