<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PaymentOrder;
use App\Models\UserWallet;
use App\Models\WalletTransaction;

class PaymentOrderController extends Controller
{
    // =========================
    // LIST ALL TRANSACTIONS
    // (Manual + Razorpay + PayPal)
    // =========================
    public function index(Request $request)
    {
        $query = PaymentOrder::with(['user', 'subscription'])->latest();

        if ($request->filled('gateway') && $request->gateway !== 'all') {
            $query->where('gateway', $request->gateway);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        $stats = [
            'total'          => PaymentOrder::count(),
            'success'        => PaymentOrder::where('status', 'success')->count(),
            'pending'        => PaymentOrder::where('status', 'pending')->count(),
            'failed'         => PaymentOrder::where('status', 'failed')->count(),
            'manual_pending' => PaymentOrder::where('gateway', 'manual')->where('status', 'pending')->count(),
            'total_credited' => PaymentOrder::where('status', 'success')->sum('amount'),
        ];

        return view('admin.pages.payment-orders', compact('orders', 'stats', 'request'));
    }

    // =========================
    // APPROVE MANUAL PAYMENT
    // — wallet credit + order success
    // =========================
    public function approve($id)
    {
        $order = PaymentOrder::findOrFail($id);

        if ($order->gateway !== 'manual') {
            return response()->json([
                'status'  => false,
                'message' => 'Only manual payments can be approved from here. Razorpay/PayPal are auto-verified.',
            ], 422);
        }

        if ($order->status === 'success') {
            return response()->json([
                'status'  => false,
                'message' => 'This payment is already approved.',
            ], 422);
        }

        DB::beginTransaction();

        try {

            $wallet = UserWallet::firstOrCreate(
                ['user_id' => $order->user_id],
                ['credits' => 0]
            );

            $wallet->increment('credits', $order->credits);

            WalletTransaction::create([
                'user_id' => $order->user_id,
                'type'    => 'credit',
                'credits' => $order->credits,
                'amount'  => $order->amount,
                'message' => 'Manual payment approved by admin — Wallet credited',
            ]);

            $order->update(['status' => 'success']);

            DB::commit();

            return response()->json([
                'status'         => true,
                'message'        => 'Wallet credited successfully.',
                'wallet_balance' => $wallet->credits,
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // =========================
    // REJECT MANUAL PAYMENT
    // =========================
    public function reject($id)
    {
        $order = PaymentOrder::findOrFail($id);

        if ($order->gateway !== 'manual') {
            return response()->json([
                'status'  => false,
                'message' => 'Only manual payments can be rejected from here.',
            ], 422);
        }

        if ($order->status === 'success') {
            return response()->json([
                'status'  => false,
                'message' => 'Already approved payments cannot be rejected.',
            ], 422);
        }

        $order->update(['status' => 'failed']);

        return response()->json([
            'status'  => true,
            'message' => 'Payment marked as rejected.',
        ]);
    }
}