<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VtuController;

use App\Http\Controllers\WebhookController;

// Bossu Data Hub Webhook Listener
Route::post('/webhooks/bossu', [WebhookController::class, 'handleBossuWebhook']);
// Bossu Data Hub Webhook Listener
Route::post('/webhooks/bossu', [WebhookController::class, 'handleBossuWebhook']);

// All routes inside this group require a valid Bearer Token from Sanctum!
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    
    // Check their own user info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // B2B VTU Endpoints
    Route::post('/buy-data', [VtuController::class, 'purchase']);
    Route::get('/status/{reference}', [VtuController::class, 'status']);
    
});