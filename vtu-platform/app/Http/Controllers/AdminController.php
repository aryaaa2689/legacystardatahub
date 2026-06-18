<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Network;
use App\Models\DataPlan;
use App\Services\VTU\VtuProviderInterface;
use App\Models\User;
use App\Models\Storefront;
use App\Models\Transaction;
use App\Models\Setting;

class AdminController extends Controller
{
    // ---------------------------------------------------------
    // EXISTING CORE ADMIN FEATURES (PHASE 4)
    // ---------------------------------------------------------

    // 1. Show the Admin Dashboard
    public function dashboard()
    {
        $totalTransactions = Transaction::count();
        $totalVolume = Transaction::where('status', 'successful')->sum('amount');
        $totalPackages = DataPlan::count();
        $recentTransactions = Transaction::with('user')->latest()->take(5)->get();

        // Check the database for the active provider (default to bossu if not set)
        $activeProvider = Setting::where('key', 'active_vtu_provider')->value('value') ?? 'bossu';

        return view('admin.dashboard', compact('totalTransactions', 'totalVolume', 'totalPackages', 'recentTransactions', 'activeProvider'));
    }

    // 2. The Finalized Package Importer
    public function importPackages(VtuProviderInterface $vtuEngine)
    {
        if (Network::count() === 0) {
            Network::create(['name' => 'MTN', 'is_active' => true]);
            Network::create(['name' => 'Telecel', 'is_active' => true]);
            Network::create(['name' => 'AT', 'is_active' => true]);
        }

        $networks = Network::where('is_active', true)->get();
        $importedCount = 0;

        foreach ($networks as $network) {
            try {
                $response = $vtuEngine->getPackages($network->name);

                if (isset($response['data']) && is_array($response['data'])) {
                    foreach ($response['data'] as $package) {
                        $planId = $package['package_key'] ?? null;
                        $rawName = $package['display_name'] ?? 'Data Plan';
                        $price = $package['price'] ?? 0;

                        if (!$planId) continue;

                        $fullName = str_contains(strtoupper($rawName), strtoupper($network->name)) 
                                    ? $rawName 
                                    : $network->name . ' ' . $rawName;

                        DataPlan::updateOrCreate(
                            [
                                'network_id' => $network->id,
                                'api_plan_id' => $planId
                            ],
                            [
                                'name' => $fullName,
                                'base_price' => $price,
                                'sell_price' => $price * 1.10,      // Retail: 10% profit
                                'agent_price' => $price * 1.05,     // Agent: 5% profit
                                'reseller_price' => $price * 1.02,  // Reseller: 2% profit
                                'is_active' => true,
                            ]
                        );
                        $importedCount++;
                    }
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return redirect()->route('admin.dashboard')->with('success', "Success! Imported {$importedCount} live packages from Bossu Data Hub.");
    }

    // 3. User Management Page
    public function users()
    {
        $users = User::with('wallet')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    // 4. Manual Wallet Adjustment
    public function adjustWallet(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.1',
            'action' => 'required|in:credit,debit',
            'description' => 'required|string|max:255'
        ]);

        $user = User::findOrFail($id);
        $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);

        if ($request->action === 'debit' && $wallet->balance < $request->amount) {
            return back()->with('error', 'Cannot debit! User does not have enough funds.');
        }

        Transaction::create([
            'user_id' => $user->id,
            'reference' => 'ADMIN-' . strtoupper(uniqid()),
            'type' => $request->action === 'credit' ? 'deposit' : 'debit',
            'amount' => $request->amount,
            'status' => 'successful',
            'description' => 'Admin Adjustment: ' . $request->description,
        ]);

        if ($request->action === 'credit') {
            $wallet->balance += $request->amount;
        } else {
            $wallet->balance -= $request->amount;
        }
        $wallet->save();

        return back()->with('success', "Successfully applied a {$request->action} of GHS {$request->amount} to {$user->name}'s wallet.");
    }

    // 5. The Provider Switcher
    public function switchProvider(Request $request)
    {
        // Add MasterNet to the allowed validation list!
        $request->validate([
            'provider' => 'required|in:bossu,masta,masternet'
        ]);

        Setting::updateOrCreate(
            ['key' => 'active_vtu_provider'],
            ['value' => $request->provider]
        );

        // Map the provider keys to display names
        $providerNames = [
            'bossu' => 'Bossu Data Hub',
            'masta' => 'Masta Hub',
            'masternet' => 'MasterNet Data Hub'
        ];

        $providerName = $providerNames[$request->provider] ?? ucfirst($request->provider);

        return back()->with('success', "Traffic seamlessly routed! Active VTU Provider is now {$providerName}.");
    }


    // ---------------------------------------------------------
    // NEW ADMIN FEATURES (PHASE 5 UPGRADES)
    // ---------------------------------------------------------

    // 6. Upgrade or Change User Roles
    public function updateRole(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:user,agent,reseller,admin']);
        
        $user = User::findOrFail($id);
        $user->update(['role' => $request->role]);

        return back()->with('success', "{$user->name}'s role upgraded to " . strtoupper($request->role));
    }

    // 7. Approve Reseller Storefronts
    public function approveReseller($id)
    {
        $storefront = Storefront::findOrFail($id);
        
        // Approve the storefront and upgrade the user to a reseller simultaneously
        $storefront->update(['status' => 'approved']);
        $storefront->user->update(['role' => 'reseller']);

        return back()->with('success', "Storefront {$storefront->store_name} approved and user upgraded to Reseller!");
    }

    // 8. Edit Imported Packages & Prices
    public function updatePackage(Request $request, $id)
    {
        $request->validate([
            'sell_price' => 'required|numeric|min:0',
            'agent_price' => 'nullable|numeric|min:0',
            'name' => 'required|string',
        ]);

        $plan = DataPlan::findOrFail($id);
        $plan->update([
            'name' => $request->name,
            'sell_price' => $request->sell_price,
            'agent_price' => $request->agent_price ?? $plan->agent_price, 
        ]);

        return back()->with('success', "Package {$plan->name} updated successfully.");
    }

    // 9. Filter Resellers & View Stats
    public function resellerStats(Request $request)
    {
        $resellers = User::where('role', 'reseller')
            ->with(['storefront', 'transactions' => function($query) {
                $query->where('status', 'successful'); 
            }])
            ->get()
            ->map(function ($reseller) {
                $reseller->total_sales_volume = $reseller->transactions->sum('amount');
                $reseller->total_transactions = $reseller->transactions->count();
                return $reseller;
            });

        return view('admin.resellers', compact('resellers'));
    }

    // 10. Add Manual Package
    public function storePackage(Request $request)
    {
        $request->validate([
            'network_id' => 'required|exists:networks,id',
            'api_plan_id' => 'required|string',
            'name' => 'required|string',
            'base_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'agent_price' => 'required|numeric|min:0',
        ]);

        DataPlan::create([
            'network_id' => $request->network_id,
            'api_plan_id' => $request->api_plan_id,
            'name' => $request->name,
            'base_price' => $request->base_price,
            'sell_price' => $request->sell_price,
            'agent_price' => $request->agent_price,
            'reseller_price' => $request->agent_price, // Defaulting reseller to agent price for manual setups
            'is_active' => true,
        ]);

        return back()->with('success', "Success! Manual package {$request->name} has been created.");
    }

    // 11. Retry Stalled API Orders
    public function retryOrder(Request $request, $id, VtuProviderInterface $vtuEngine)
    {
        $txn = Transaction::findOrFail($id);

        // Extract the Plan Name and Phone from our standardized description
        // Expected format: "Processing: MTN 1GB to 0541234567"
        if (preg_match('/Processing: (.*) to (\d+)/', $txn->description, $matches)) {
            $planName = trim($matches[1]);
            $phone = $matches[2];

            $plan = DataPlan::where('name', $planName)->first();

            if (!$plan) {
                return back()->with('error', 'Could not find the associated Data Plan to retry.');
            }

            try {
                // Fire the API again!
                $vtuEngine->buyData($phone, $plan->network->name, $plan->api_plan_id, $txn->reference);

                // If successful, mark as complete and update description
                $txn->update([
                    'status' => 'successful',
                    'description' => str_replace('Processing:', 'Purchased:', $txn->description)
                ]);

                return back()->with('success', "Order successfully pushed to {$phone}!");

            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Manual VTU Retry Failed: ' . $e->getMessage());
                return back()->with('error', 'API rejected the request again. Ensure your provider wallet is funded.');
            }
        }

        return back()->with('error', 'Could not parse order details from the transaction description.');
    }

    public function ledger()
    {
        // Fetch all transactions, newest first, 50 per page
        $transactions = \App\Models\Transaction::with('user')->latest()->paginate(50);
        
        return view('admin.ledger', compact('transactions'));
    }
}