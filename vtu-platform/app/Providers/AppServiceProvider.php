<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use App\Services\VTU\VtuProviderInterface;
use App\Services\VTU\Providers\BossuDataHubProvider; 
use App\Services\VTU\Providers\MasterNetProvider;
use App\Services\VTU\Providers\Refer2BundleService; // <-- ADDED: Reference to Refer2Bundle Engine

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Services\VTU\VtuProviderInterface::class, function ($app) {
            
            // 1. Default to Bossu Data Hub
            $activeProvider = 'bossu'; 

            // 2. Safely check the database to see what the Admin selected
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                    $setting = \App\Models\Setting::where('key', 'active_vtu_provider')->first();
                    if ($setting) {
                        $activeProvider = $setting->value;
                    }
                }
            } catch (\Exception $e) {
                // If the database isn't set up yet, ignore and use default
            }

            // 3. Return the correct engine instance!
            if ($activeProvider === 'masternet') {
                return new \App\Services\VTU\Providers\MasterNetProvider(); 
            }

            if ($activeProvider === 'refer2bundle') {
                return new \App\Services\VTU\Providers\Refer2BundleService(); // <-- ADDED: Resolve Engine mapping
            }
            
            // Fallback & Default
            return new \App\Services\VTU\Providers\BossuDataHubProvider();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 4. The bulletproof Codespaces proxy fix
        if (config('app.env') !== 'local' || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}