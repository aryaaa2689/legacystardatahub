<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WalletController extends Controller
{
    /**
     * Initialize the transaction and redirect to Paystack
     */
    public function redirectToGateway(Request $request)
    {
        // 1. Ensure they entered a valid amount
        $request->validate(['amount' => 'required|numeric|min:1']);

        // CALCULATE THE 3% FEE
        $depositAmount = $request->amount; 
        $fee = $depositAmount * 0.03;
        $totalToCharge = $depositAmount + $fee;

        // 2. Call Paystack securely using your Secret Key
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'amount' => $totalToCharge * 100, // Paystack requires the total amount in pesewas
                'email' => auth()->user()->email,
                'callback_url' => url('/payment/callback'),
                // We pass the original intended amount as "metadata" so we remember it!
                'metadata' => [
                    'intended_deposit' => $depositAmount 
                ]
            ]);

        // 3. If Paystack says okay, redirect the user to the payment screen
        if ($response->successful()) {
            return redirect($response['data']['authorization_url']);
        }

        return back()->with('error', 'Could not connect to Paystack. Please try again.');
    }

    /**
     * Verify the payment when they return
     */
    public function handleGatewayCallback(Request $request)
    {
        $reference = $request->query('reference');

        if (!$reference) {
            return redirect()->route('dashboard')->with('error', 'Payment reference missing.');
        }

        // 1. Ask Paystack to verify if this specific transaction was successful
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->successful() && $response['data']['status'] === 'success') {
            
            // 2. Find the authenticated user
            $user = auth()->user();
            $wallet = $user->wallet;
            
            // 3. If they don't have a wallet yet, create one on the fly!
            if (!$wallet) {
                $wallet = new \App\Models\Wallet();
                $wallet->user_id = $user->id;
                $wallet->balance = 0.00;
            }
            
            // 4. Convert pesewas back to GHS (This is the total charged, e.g., 10.30)
            $amountPaid = $response['data']['amount'] / 100;
            
            // 5. Extract the original intended deposit amount (e.g., 10.00) from the metadata
            $actualDeposit = $response['data']['metadata']['intended_deposit'] ?? $amountPaid;
            
            // 6. Update the balance with ONLY the intended deposit
            $wallet->balance += $actualDeposit;
            $wallet->save();

            return redirect()->route('dashboard')->with('success', "Successfully deposited GHS {$actualDeposit} (Includes 3% gateway fee).");
        }

        return redirect()->route('dashboard')->with('error', 'Payment failed or was canceled.');
    }
}