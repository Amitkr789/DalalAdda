<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentOrder;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // ... purane store()/update()/delete() methods waise hi rehne do ...

    // =========================
    // MAKE PAYMENT PAGE
    // — active gateways fetch karke checkout page dikhata hai
    // =========================
    public function makePayment($amount, $planId = null)
    {
        $gateways = PaymentGateway::active()->get()->keyBy('key');

        $plan = $planId ? Subscription::find($planId) : null;

        $credits = $plan->credits ?? null;

        return view('payment', compact('gateways', 'amount', 'plan', 'credits'));
    }

    // =========================
    // MANUAL PAYMENT — "I've Paid" confirm
    // — order pending create hota hai, admin manually
    //   wallet credit karega (existing /admin/user/wallet route se)
    // =========================
    public function manualSubmit(Request $request)
    {
        $request->validate([
            'amount'  => 'required|numeric|min:1',
            'plan_id' => 'nullable|integer',
        ]);

        $plan = $request->plan_id ? Subscription::find($request->plan_id) : null;

        PaymentOrder::create([
            'user_id'         => Auth::id(),
            'subscription_id' => $plan->id ?? null,
            'gateway'         => 'manual',
            'amount'          => $request->amount,
            'credits'         => $plan->credits ?? 0,
            'status'          => 'pending',
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Payment marked as submitted. Our team will verify and credit your wallet shortly.',
        ]);
    }
}