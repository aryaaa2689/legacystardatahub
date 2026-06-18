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

// Public White-Label Storefronts
Route::get('/store/payment/callback', [PublicStoreController::class, 'callback'])->name('store.callback');
Route::get('/store/{slug}', [PublicStoreController::class, 'show'])->name('store.public');
Route::post('/store/{slug}/checkout', [PublicStoreController::class, 'checkout'])->name('store.checkout');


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
    
    // VTU Engine Integrations
    Route::post('/import-packages', [AdminController::class, 'importPackages'])->name('import-packages');
    Route::post('/switch-provider', [AdminController::class, 'switchProvider'])->name('switch-provider'); 
    
    // System User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/wallet', [AdminController::class, 'adjustWallet'])->name('users.wallet');
    Route::patch('/users/{id}/role', [AdminController::class, 'updateRole'])->name('users.role');

    // Storefront Approvals
    Route::patch('/storefronts/{id}/approve', [AdminController::class, 'approveReseller'])->name('storefronts.approve');

    // Live Package Modification
    Route::post('/packages/store', [AdminController::class, 'storePackage'])->name('packages.store');
    Route::patch('/packages/{id}', [AdminController::class, 'updatePackage'])->name('packages.update');

    // Whitelabel Analytics Monitoring
    Route::get('/resellers', [AdminController::class, 'resellerStats'])->name('resellers');
    
    // Master Ledger Route (Fixed prefixing!)
    Route::get('/ledger', [AdminController::class, 'ledger'])->name('ledger');
});

require __DIR__.'/auth.php';