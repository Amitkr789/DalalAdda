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

class RazorpayController extends Controller
{
    // =========================
    // CREATE ORDER
    // =========================
    public function createOrder(Request $request)
    {
        $request->validate([
            'amount'  => 'required|numeric|min:1',
            'plan_id' => 'nullable|integer',
        ]);

        $gateway = PaymentGateway::where('key', 'razorpay')
            ->where('is_active', true)
            ->first();

        if (!$gateway) {
            return response()->json(['status' => false, 'message' => 'Razorpay is not available right now'], 422);
        }

        $keyId     = $gateway->getConfigValue('key_id');
        $keySecret = $gateway->getConfigValue('key_secret');

        if (!$keyId || !$keySecret) {
            return response()->json(['status' => false, 'message' => 'Razorpay is not configured'], 422);
        }

        $plan        = $request->plan_id ? Subscription::find($request->plan_id) : null;
        $amountPaise = (int) round($request->amount * 100);

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount'   => $amountPaise,
                'currency' => 'INR',
                'receipt'  => 'wallet_' . Auth::id() . '_' . time(),
            ]);

        if ($response->failed()) {
            return response()->json(['status' => false, 'message' => 'Could not create Razorpay order'], 422);
        }

        $orderData = $response->json();

        PaymentOrder::create([
            'user_id'          => Auth::id(),
            'subscription_id'  => $plan->id ?? null,
            'gateway'          => 'razorpay',
            'amount'           => $request->amount,
            'credits'          => $plan->credits ?? 0,
            'gateway_order_id' => $orderData['id'],
            'status'           => 'pending',
            'meta'             => $orderData,
        ]);

        return response()->json([
            'status'     => true,
            'order_id'   => $orderData['id'],
            'amount'     => $amountPaise,
            'currency'   => 'INR',
            'key'        => $keyId,
            'name'       => config('app.name'),
            'user_email' => Auth::user()->email,
            'user_phone' => Auth::user()->phone,
        ]);
    }

    // =========================
    // VERIFY PAYMENT (signature check + wallet credit)
    // =========================
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id'   => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature'  => 'required',
        ]);

        $order = PaymentOrder::where('gateway_order_id', $request->razorpay_order_id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if (!$order) {
            return response()->json(['status' => false, 'message' => 'Order not found'], 404);
        }

        $gateway   = PaymentGateway::where('key', 'razorpay')->first();
        $keySecret = $gateway->getConfigValue('key_secret');

        $generatedSignature = hash_hmac(
            'sha256',
            $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
            $keySecret
        );

        if (!hash_equals($generatedSignature, $request->razorpay_signature)) {
            $order->update(['status' => 'failed']);
            return response()->json(['status' => false, 'message' => 'Payment verification failed'], 422);
        }

        $order->update([
            'status'             => 'success',
            'gateway_payment_id' => $request->razorpay_payment_id,
        ]);

        $wallet = UserWallet::firstOrCreate(['user_id' => $order->user_id], ['credits' => 0]);
        $wallet->increment('credits', $order->credits);

        WalletTransaction::create([
            'user_id' => $order->user_id,
            'type'    => 'credit',
            'credits' => $order->credits,
            'amount'  => $order->amount,
            'message' => 'Razorpay payment - Wallet credited',
        ]);

        return response()->json([
            'status'         => true,
            'message'        => 'Payment successful! Wallet credited.',
            'wallet_balance' => $wallet->credits,
        ]);
    }
}
