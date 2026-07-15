<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPlan;
use App\Services\VTU\VtuProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GuestCheckoutController extends Controller
{
    // 1. Send Guest to Paystack
    public function initiate(Request $request)
    {
        $request->validate([
            'network' => 'required',
            'plan_id' => 'required',
            'phone' => 'required|string|max:15',
            'email' => 'required|email' // Paystack requires an email for receipts
        ]);

        $plan = DataPlan::with('network')->where('api_plan_id', $request->plan_id)->firstOrFail();
        $reference = 'GST-' . strtoupper(uniqid());

        // Safety fallback: Ensure we always have a valid price to charge
        $priceToCharge = $plan->sell_price > 0 ? $plan->sell_price : $plan->base_price;

        // Temporarily save the order details in the session so we remember them after Paystack
        session(['guest_order' => [
            'phone' => $request->phone,
            'network' => $plan->network->name,
            'plan_id' => $plan->api_plan_id,
            'amount' => $priceToCharge,
            'reference' => $reference
        ]]);

        // Initialize Paystack Checkout
        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))->post('https://api.paystack.co/transaction/initialize', [
            'amount' => (int) round($priceToCharge * 100), // Enforced absolute integer (The Fix!)
            'email' => $request->email,
            'reference' => $reference,
            'callback_url' => route('guest.callback')
        ]);

        if ($response->successful()) {
            return redirect($response->json('data.authorization_url'));
        }

        // Log the actual error from Paystack so you can see exactly why it failed in storage/logs/laravel.log
        Log::error('Paystack Init Failed (Guest): ' . $response->body());

        return back()->with('error', 'Payment gateway unavailable. Try again later.');
    }

    // 2. Handle the Return from Paystack & Send the Data
    public function callback(Request $request, VtuProviderInterface $vtuEngine)
    {
        $reference = $request->query('reference');
        $order = session('guest_order');

        if (!$reference || !$order || $reference !== $order['reference']) {
            return redirect('/')->with('error', 'Invalid payment session.');
        }

        // Verify with Paystack to ensure they actually paid
        $verify = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($verify->successful() && $verify->json('data.status') === 'success') {
            
            // PAYMENT SUCCESSFUL! Hit VTU API to deliver the data.
            try {
                $vtuEngine->buyData($order['phone'], $order['network'], $order['plan_id'], $reference);
                
                // Clear session and send to the "Create Account" success screen
                session()->forget('guest_order');
                return redirect()->route('guest.success')->with('message', "Success! Your data is on the way to {$order['phone']}.");

            } catch (\Exception $e) {
                Log::error('Guest VTU Error: ' . $e->getMessage());
                
                $plan = \App\Models\DataPlan::where('api_plan_id', $order['plan_id'])->first();

                // Log it for admin to manually process
                \App\Models\Transaction::create([
                    'user_id' => null, // Guest
                    'reference' => $reference,
                    'type' => 'guest_purchase',
                    'amount' => $order['amount'],
                    'status' => 'processing',
                    'description' => "Processing: " . ($plan ? $plan->name : 'Data Plan') . " to {$order['phone']}" 
                ]);

                session()->forget('guest_order');
                return redirect()->route('guest.success')->with('message', "Success! Your payment was received and data is processing for {$order['phone']}.");
            }
        }

        return redirect('/')->with('error', 'Payment was canceled or failed.');
    }
}