<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Http\Request;
use App\Models\PaypalTransaction;
class PaypalController extends Controller
{
    public function createPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $request->amount
                    ]
                ]
            ]
        ]);

        // Save transaction 
        PaypalTransaction::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'paypal_order_id' => $response['id'] ?? null,
            'amount' => $request->amount,
            'currency' => 'USD',
            'status' => 'created',
            'raw_response' => $response
        ]);

        return response()->json($response);
    }

     // Capture Payment (MOST IMPORTANT STEP)
    public function capturePayment(Request $request)
{
    $request->validate([
        'order_id' => 'required'
    ]);

    $provider = new PayPalClient;
    $provider->setApiCredentials(config('paypal'));
    $provider->getAccessToken();

    $response = $provider->capturePaymentOrder($request->order_id);

    // Find transaction
    $transaction = PaypalTransaction::where('paypal_order_id', $request->order_id)->first();

    if (!$transaction) {
        return response()->json([
            'status' => 'failed',
            'message' => 'Transaction not found'
        ]);
    }

    // Update transaction
    $transaction->update([
        'paypal_capture_id' => $response['id'] ?? null,
        'status' => $response['status'] ?? 'failed',
        'raw_response' => $response
    ]);

    // If payment success
    if (isset($response['status']) && $response['status'] === 'COMPLETED') {

        // Prevent duplicate wallet entry
        $exists = UserWallet::where('user_id', $transaction->user_id)
            ->where('transaction_id', $transaction->paypal_capture_id)
            ->first();

        if (!$exists) {

            //  Get subscription from product_id
            $subscription = \App\Models\Subscription::find($transaction->product_id);

            if (!$subscription) {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Subscription plan not found'
                ]);
            }

            // Add credits to wallet
            $wallet = UserWallet::where('user_id', $transaction->user_id)->first();

            if ($wallet) {
                // update existing wallet
                $wallet->credits += $subscription->credits;
                $wallet->save();
            } else {
                // create new wallet
                UserWallet::create([
                    'user_id' => $transaction->user_id,
                    'credits' => $subscription->credits
                ]);
            }

            // (Optional) store transaction mapping in wallet table if needed
            UserWallet::where('user_id', $transaction->user_id)
                ->update([
                    'transaction_id' => $transaction->paypal_capture_id
                ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Payment completed & credits added to wallet'
        ]);
    }

    return response()->json([
        'status' => 'failed',
        'message' => 'Payment not completed',
        'data' => $response
    ]);
}
}
