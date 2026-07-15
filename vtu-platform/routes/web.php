<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\PublicStoreController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestCheckoutController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\StorefrontAuthController;
use App\Http\Controllers\StorefrontCustomerController;

// ---------------------------------------------------------
// 1. PUBLIC ROUTES & STOREFRONT FLOWS
// ---------------------------------------------------------
Route::get('/', function () {
    $networks = \App\Models\Network::where('is_active', true)->get();
    $dataPlans = \App\Models\DataPlan::where('is_active', true)->get();
    return view('welcome', compact('networks', 'dataPlans'));
})->name('home');

// Guest Checkout Flow
Route::post('/guest/checkout', [GuestCheckoutController::class, 'initiate'])->name('guest.checkout');
Route::get('/guest/callback', [GuestCheckoutController::class, 'callback'])->name('guest.callback');
Route::get('/guest/success', function() {
    return view('guest.success');
})->name('guest.success');

// Wallet Deposit Callback
Route::get('/payment/callback', [WalletController::class, 'handleGatewayCallback']);

// ==========================================
// STOREFRONT ROUTES (ORDER MATTERS HERE!)
// ==========================================

// 1. Protected Customer Dashboard (MUST be before wildcards)
Route::middleware(['auth:store_customer'])->group(function () {
    Route::get('/store/dashboard', [StorefrontCustomerController::class, 'dashboard'])->name('store.dashboard');
});

// 2. Storefront Customer Auth POST routes
Route::post('/store/register', [StorefrontAuthController::class, 'register'])->name('store.register.submit');
Route::post('/store/login', [StorefrontAuthController::class, 'login'])->name('store.login.submit');
Route::post('/store/logout', [StorefrontAuthController::class, 'logout'])->name('store.logout');

// 3. Storefront Customer Auth GET routes
Route::get('/store/{slug}/login', [PublicStoreController::class, 'loginForm'])->name('store.login');
Route::get('/store/{slug}/register', [PublicStoreController::class, 'registerForm'])->name('store.register');

// 4. Public White-Label Storefronts (Wildcard goes absolute last)
Route::get('/store/payment/callback', [PublicStoreController::class, 'callback'])->name('store.callback');
Route::post('/store/{slug}/checkout', [PublicStoreController::class, 'checkout'])->name('store.checkout');
Route::get('/store/{slug}', [PublicStoreController::class, 'show'])->name('store.public');


// ---------------------------------------------------------
// 2. AUTHENTICATED USER ROUTES
// ---------------------------------------------------------
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Main User Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $networks = \App\Models\Network::where('is_active', true)->get();
        $dataPlans = \App\Models\DataPlan::where('is_active', true)->get();
        $recentTransactions = $user->transactions()->latest()->take(5)->get();
        
        $referralCount = $user->referrals()->count();
        $referralEarnings = $user->transactions()
            ->where('type', 'referral_bonus')
            ->where('status', 'successful')
            ->sum('amount');

        return view('dashboard', compact('networks', 'dataPlans', 'recentTransactions', 'referralCount', 'referralEarnings'));
    })->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Wallet Deposit Initialization
    Route::post('/pay', [WalletController::class, 'redirectToGateway'])->name('pay'); 
    
    // Web Checkout Core
    Route::post('/buy-data', [CheckoutController::class, 'process'])->name('checkout.process');

    // Reseller Vendor Workspace
    Route::get('/reseller-hub', [StorefrontController::class, 'index'])->name('reseller-hub');
    Route::post('/reseller-hub/apply', [StorefrontController::class, 'apply'])->name('storefront.apply');
    Route::post('/reseller-hub/prices', [StorefrontController::class, 'savePrices'])->name('storefront.save-prices');

    // Developer API Integration Hub
    Route::get('/developer-hub', [DeveloperController::class, 'index'])->name('developer-hub');
    Route::post('/developer-hub/generate', [DeveloperController::class, 'generateKey'])->name('developer.generate-key');
});


// ---------------------------------------------------------
// 3. ADMIN CONTROL CENTER (PREFIX: /admin)
// ---------------------------------------------------------
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // System Analytics Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Async Fulfillment Engine - Manual Retry
    Route::post('/transactions/{id}/retry', [AdminController::class, 'retryOrder'])->name('transactions.retry');
    
    // Async Fulfillment Engine - Manual Retry & Status Override
    Route::patch('/transactions/{id}/status', [AdminController::class, 'updateTransactionStatus'])->name('transactions.status'); 

    // VTU Engine Integrations
    Route::post('/import-packages', [AdminController::class, 'importPackages'])->name('import-packages');
    Route::get('/import/refer2bundle', [WebhookController::class, 'importRefer2BundlePackages'])->name('import.refer2bundle');
    Route::post('/switch-provider', [AdminController::class, 'switchProvider'])->name('switch-provider'); 
    
    // System User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/wallet', [AdminController::class, 'adjustWallet'])->name('users.wallet');
    Route::patch('/users/{id}/role', [AdminController::class, 'updateRole'])->name('users.role');

    // Storefront Approvals
    Route::patch('/storefronts/{id}/approve', [AdminController::class, 'approveReseller'])->name('storefronts.approve');

    // Live Package Modification
    Route::post('/packages/store', [AdminController::class, 'storePackage'])->name('packages.store');
    Route::delete('/packages/bulk-delete', [AdminController::class, 'bulkDeletePackages'])->name('packages.bulk-delete');
    
    Route::patch('/packages/bulk-update', [AdminController::class, 'bulkUpdatePackages'])->name('packages.bulk-update');
    Route::patch('/packages/{id}', [AdminController::class, 'updatePackage'])->name('packages.update');

    // Whitelabel Analytics Monitoring
    Route::get('/resellers', [AdminController::class, 'resellerStats'])->name('resellers');
    
    // Master Ledger Route
    Route::get('/ledger', [AdminController::class, 'ledger'])->name('ledger');

    // Order Status Sync
    Route::post('/transactions/{id}/sync', [AdminController::class, 'syncTransactionStatus'])->name('transactions.sync');

    //Toggle Data Plan Visibility
    Route::post('/packages/{id}/toggle', [\App\Http\Controllers\AdminController::class, 'togglePlanVisibility'])->name('packages.toggle');
});

Route::get('/reverse-fix-plans', function () {
    // The mapping of numbers to the exact text strings the API wants
    $apiData = [
        'MTN' => [
            '1GB' => 162, '2GB' => 218, '3GB' => 147, '4GB' => 220, '5GB' => 221,
            '6GB' => 222, '10GB' => 223, '15GB' => 224, '20GB' => 225, '25GB' => 226,
            '30GB' => 227, '40GB' => 228, '50GB' => 235
        ],
        'AT' => [
            '1GB' => 230, '2GB' => 163, '3GB' => 164, '4GB' => 165, '5GB' => 166,
            '6GB' => 167, '7GB' => 168, '8GB' => 169, '10GB' => 170, '15GB' => 171,
            '20GB' => 172, '25GB' => 173, '30GB' => 174, '40GB' => 175, '50GB' => 176
        ],
        'TELECEL' => [
            '10GB' => 178, '15GB' => 179, '20GB' => 180, '25GB' => 181, '30GB' => 182,
            '40GB' => 183, '50GB' => 184
        ]
    ];

    $updatedCount = 0;

    foreach ($apiData as $networkName => $plans) {
        foreach ($plans as $planName => $bundleId) {
            // Find any plan currently holding this numeric bundle ID in the database
            $dbPlans = \App\Models\DataPlan::where('api_plan_id', (string)$bundleId)
                                           ->orWhere('api_plan_id', $bundleId)
                                           ->get();
            
            foreach ($dbPlans as $dbPlan) {
                // Swap the number (162) back to the text (1GB)
                $dbPlan->update(['api_plan_id' => $planName]);
                $updatedCount++;
            }
        }
    }

    return "<h2 style='color:green; font-family:sans-serif; padding:20px;'>Success! {$updatedCount} Data Plans have been automatically reverted to text strings (e.g., 1GB)!</h2>";
});

require __DIR__.'/auth.php';