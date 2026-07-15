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

        $providerNames = [
            'bossu' => 'Bossu Data Hub',
            'masta' => 'Masta Hub',
            'masternet' => 'MasterNet Data Hub',
            'refer2bundle' => 'Refer2Bundle API'
        ];
        $activeKey = Setting::where('key', 'active_vtu_provider')->value('value') ?? 'bossu';
        $providerLabel = $providerNames[$activeKey] ?? 'Active Provider';

        return redirect()->route('admin.dashboard')->with('success', "Success! Imported {$importedCount} live packages from {$providerLabel}.");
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
        $request->validate([
            'provider' => 'required|in:bossu,masta,masternet,refer2bundle'
        ]);

        Setting::updateOrCreate(
            ['key' => 'active_vtu_provider'],
            ['value' => $request->provider]
        );

        $providerNames = [
            'bossu' => 'Bossu Data Hub',
            'masta' => 'Masta Hub',
            'masternet' => 'MasterNet Data Hub',
            'refer2bundle' => 'Refer2Bundle API'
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
            'reseller_price' => 'required|numeric|min:0', 
        ]);

        DataPlan::create([
            'network_id' => $request->network_id,
            'api_plan_id' => $request->api_plan_id,
            'name' => $request->name,
            'base_price' => $request->base_price,
            'sell_price' => $request->sell_price,
            'agent_price' => $request->agent_price,
            'reseller_price' => $request->reseller_price,
            'is_active' => true,
        ]);

        return back()->with('success', "Success! Manual package {$request->name} has been created.");
    }

    // 11. Retry Stalled API Orders
    public function retryOrder(Request $request, $id, VtuProviderInterface $vtuEngine)
    {
        $txn = Transaction::findOrFail($id);

        if (preg_match('/Processing: (.*) to (\d+)/i', $txn->description, $matches)) {
            $planName = trim($matches[1]);
            $phone = $matches[2];

            $plan = DataPlan::where('name', $planName)->first();

            if (!$plan) {
                return back()->with('error', 'Could not find the associated Data Plan to retry.');
            }

            try {
                $vtuEngine->buyData($phone, $plan->network->name, $plan->api_plan_id, $txn->reference);

                $txn->update([
                    'status' => 'successful',
                    'description' => str_replace('Processing:', 'Purchased:', $txn->description)
                ]);

                return back()->with('success', "Order successfully pushed to {$phone}!");

            } catch (\Exception $e) {
                // Log the error for the developer
                \Illuminate\Support\Facades\Log::error('Manual VTU Retry Failed: ' . $e->getMessage());
                
                // Show the ACTUAL error message to the admin on the dashboard
                return back()->with('error', 'API Error: ' . $e->getMessage());
            }
        }

        return back()->with('error', 'Could not parse order details from the transaction description.');
    }

    // 12. Master Ledger with Search & Filtering
    public function ledger(Request $request)
    {
        $query = Transaction::with('user')->latest();

        // Search by Reference ID, Phone Number (Description), or User Name
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('reference', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('user', function($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // Filter by specific Date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->paginate(50)->appends($request->all());
        
        return view('admin.ledger', compact('transactions'));
    }
    
    // 13. Bulk Delete Packages
    public function bulkDeletePackages(Request $request)
    {
        $request->validate([
            'plan_ids' => 'required|string'
        ]);

        $idsArray = explode(',', $request->plan_ids);
        DataPlan::whereIn('id', $idsArray)->delete();

        return back()->with('success', count($idsArray) . ' packages securely wiped from the database.');
    }

    // 14. Bulk Update Packages
    public function bulkUpdatePackages(Request $request)
    {
        $request->validate([
            'plans' => 'nullable|array',
        ]);

        if ($request->has('plans')) {
            foreach ($request->plans as $id => $data) {
                $plan = \App\Models\DataPlan::find($id);
                
                if ($plan) {
                    $newName = (!empty($data['name'])) ? $data['name'] : $plan->name;
                    $newSellPrice = (!empty($data['sell_price'])) ? (float) str_replace(',', '', $data['sell_price']) : $plan->sell_price;
                    $newAgentPrice = (!empty($data['agent_price'])) ? (float) str_replace(',', '', $data['agent_price']) : $plan->agent_price;
                    $newResellerPrice = (!empty($data['reseller_price'])) ? (float) str_replace(',', '', $data['reseller_price']) : $plan->reseller_price;

                    $plan->update([
                        'name' => $newName,
                        'sell_price' => $newSellPrice,
                        'agent_price' => $newAgentPrice,
                        'reseller_price' => $newResellerPrice,
                    ]);
                }
            }
        }

        return back()->with('success', 'Changes saved successfully! Unmodified packages were left exactly as they were.');
    }

    // 15. Manual Status Override
    public function updateTransactionStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:successful,failed,processing,pending']);
        $transaction = Transaction::findOrFail($id);

        // Security check: Only credit wallet if it wasn't successful before
        if ($request->status === 'successful' && $transaction->status !== 'successful') {
            if ($transaction->type === 'reseller_profit' || $transaction->type === 'referral_bonus') {
                $user = $transaction->user;
                $wallet = $user->wallet ?? $user->wallet()->create(['balance' => 0]);
                $wallet->increment('balance', $transaction->amount);
            }
        }

        $transaction->update(['status' => $request->status]);

        return back()->with('success', "Transaction {$transaction->reference} status manually changed to " . strtoupper($request->status));
    }

    // 16. Sync Transaction Status with Provider
    public function syncTransactionStatus($id, \App\Services\VTU\VtuProviderInterface $vtuEngine)
    {
        $txn = Transaction::findOrFail($id); 

        if (in_array($txn->status, ['successful', 'failed'])) {
            return back()->with('info', "Transaction is already marked as {$txn->status}.");
        }

        try {
            // Ask Refer2Bundle for the status
            $apiResponse = $vtuEngine->checkOrderStatus($txn->reference);

            // Extract the status
            $apiStatus = strtolower($apiResponse['data']['status'] ?? $apiResponse['status'] ?? 'processing');

            // THE UI DEBUGGER: Compress the raw API response into a readable string
            $debugData = " | RAW API DATA: " . json_encode($apiResponse);

            if (in_array($apiStatus, ['success', 'successful', 'completed'])) {
                $txn->update([
                    'status' => 'successful',
                    'description' => str_replace('Processing:', 'Purchased:', $txn->description)
                ]);
                
                // Show success AND the raw debug data on the UI
                return back()->with('success', 'Order was successfully completed!' . $debugData);
                
            } elseif (in_array($apiStatus, ['failed', 'error', 'cancelled'])) {
                $txn->update(['status' => 'failed']);
                
                if ($txn->user && $txn->amount > 0) { 
                    $txn->user->wallet->increment('balance', $txn->amount); 
                }
                
                // Show error AND the raw debug data on the UI
                return back()->with('error', 'Provider reported this order as failed. User refunded.' . $debugData);
            }

            // Show info AND the raw debug data on the UI
            return back()->with('info', 'The provider is still processing this order.' . $debugData);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Status Sync Failed: ' . $e->getMessage());
            
            // THE ERROR UI DEBUGGER: Show the exact crash message on the UI
            return back()->with('error', 'API Connection Error: ' . $e->getMessage());
        }
    }

    // Toggle Data Plan Visibility
    public function togglePlanVisibility($id)
    {
        // Assuming your model is named DataPlan
        $plan = \App\Models\DataPlan::findOrFail($id);
        
        // Flip the boolean switch (if true, make it false. If false, make it true)
        $plan->is_active = !$plan->is_active;
        $plan->save();

        $statusMessage = $plan->is_active ? 'visible to customers' : 'hidden from customers';

        return back()->with('success', "{$plan->name} is now {$statusMessage}.");
    }
}