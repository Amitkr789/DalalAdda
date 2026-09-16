<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentGateway;
use App\Models\PaymentOrder;
use App\Models\UserWallet;
use App\Models\WalletTransaction;
use App\Models\Subscription;

class PaypalController extends Controller
{
    private function gateway()
    {
        return PaymentGateway::where('key', 'paypal')->where('is_active', true)->first();
    }

    private function baseUrl($mode)
    {
        return $mode === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    private function accessToken($gateway)
    {
        $clientId     = $gateway->getConfigValue('client_id');
        $clientSecret = $gateway->getConfigValue('client_secret');
        $mode         = $gateway->getConfigValue('mode', 'sandbox');

        $response = Http::asForm()
            ->withBasicAuth($clientId, $clientSecret)
            ->post($this->baseUrl($mode) . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        return $response->failed() ? null : ($response->json()['access_token'] ?? null);
    }

    // =========================
    // CREATE ORDER
    // =========================
    public function createPayment(Request $request)
    {
        $request->validate([
            'amount'  => 'required|numeric|min:1',
            'plan_id' => 'nullable|integer',
        ]);

        $gateway = $this->gateway();

        if (!$gateway) {
            return response()->json(['status' => false, 'message' => 'PayPal is not available right now'], 422);
        }

        $token = $this->accessToken($gateway);

        if (!$token) {
            return response()->json(['status' => false, 'message' => 'PayPal is not configured correctly'], 422);
        }

        $mode = $gateway->getConfigValue('mode', 'sandbox');
        $plan = $request->plan_id ? Subscription::find($request->plan_id) : null;

        // NOTE: PayPal ka currency USD rakha hai. Agar aapka wallet
        // amount INR mein hai to yahan conversion rate laga dena.
        $response = Http::withToken($token)
            ->post($this->baseUrl($mode) . '/v2/checkout/orders', [
                'intent'         => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => 'USD',
                        'value'         => number_format($request->amount, 2, '.', ''),
                    ],
                ]],
            ]);

        if ($response->failed()) {
            return response()->json(['status' => false, 'message' => 'Could not create PayPal order'], 422);
        }

        $orderData = $response->json();

        PaymentOrder::create([
            'user_id'          => Auth::id(),
            'subscription_id'  => $plan->id ?? null,
            'gateway'          => 'paypal',
            'amount'           => $request->amount,
            'credits'          => $plan->credits ?? 0,
            'gateway_order_id' => $orderData['id'],
            'status'           => 'pending',
            'meta'             => $orderData,
        ]);

        return response()->json([
            'status'   => true,
            'order_id' => $orderData['id'],
        ]);
    }

    // =========================
    // CAPTURE ORDER (wallet credit)
    // =========================
    public function capturePayment(Request $request)
    {
        $request->validate(['order_id' => 'required']);

        $order = PaymentOrder::where('gateway_order_id', $request->order_id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if (!$order) {
            return response()->json(['status' => false, 'message' => 'Order not found'], 404);
        }

        $gateway = $this->gateway();
        $token   = $this->accessToken($gateway);
        $mode    = $gateway->getConfigValue('mode', 'sandbox');

        $response = Http::withToken($token)
            ->post($this->baseUrl($mode) . '/v2/checkout/orders/' . $request->order_id . '/capture');

        if ($response->failed()) {
            $order->update(['status' => 'failed']);
            return response()->json(['status' => false, 'message' => 'Payment capture failed'], 422);
        }

        $captureData   = $response->json();
        $captureStatus = $captureData['status'] ?? null;

        if ($captureStatus !== 'COMPLETED') {
            $order->update(['status' => 'failed', 'meta' => $captureData]);
            return response()->json(['status' => false, 'message' => 'Payment not completed'], 422);
        }

        $paymentId = $captureData['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;

        $order->update([
            'status'             => 'success',
            'gateway_payment_id' => $paymentId,
            'meta'               => $captureData,
        ]);

        $wallet = UserWallet::firstOrCreate(['user_id' => $order->user_id], ['credits' => 0]);
        $wallet->increment('credits', $order->credits);

        WalletTransaction::create([
            'user_id' => $order->user_id,
            'type'    => 'credit',
            'credits' => $order->credits,
            'amount'  => $order->amount,
            'message' => 'PayPal payment - Wallet credited',
        ]);

        return response()->json([
            'status'         => true,
            'message'        => 'Payment successful! Wallet credited.',
            'wallet_balance' => $wallet->credits,
        ]);
    }
}
