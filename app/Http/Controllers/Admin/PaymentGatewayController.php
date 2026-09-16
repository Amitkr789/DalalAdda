<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentGateway;

class PaymentGatewayController extends Controller
{
    // =========================
    // PAGE
    // =========================
    public function index()
    {
        $gateways = PaymentGateway::orderByRaw(
            "FIELD(`key`, 'manual','razorpay','paypal')"
        )->get();

        return view(
            'admin.pages.payment-gateways',
            compact('gateways')
        );
    }

    // =========================
    // TOGGLE ACTIVE / INACTIVE
    // =========================
    public function toggleStatus($id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        $gateway->is_active = !$gateway->is_active;
        $gateway->save();

        return response()->json([
            'status'    => true,
            'is_active' => $gateway->is_active,
        ]);
    }

    // =========================
    // UPDATE CONFIG (branches by gateway key)
    // =========================
    public function updateConfig(Request $request, $id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        switch ($gateway->key) {

            case 'manual':
                $this->updateManualConfig($request, $gateway);
                break;

            case 'razorpay':
                $request->validate([
                    'key_id'     => 'required|string',
                    'key_secret' => 'required|string',
                    'mode'       => 'required|in:test,live',
                ]);

                $gateway->config = [
                    'key_id'     => $request->key_id,
                    'key_secret' => $request->key_secret,
                    'mode'       => $request->mode,
                ];
                break;

            case 'paypal':
                $request->validate([
                    'client_id'     => 'required|string',
                    'client_secret' => 'required|string',
                    'mode'          => 'required|in:sandbox,live',
                ]);

                $gateway->config = [
                    'client_id'     => $request->client_id,
                    'client_secret' => $request->client_secret,
                    'mode'          => $request->mode,
                ];
                break;

            default:
                return response()->json([
                    'status'  => false,
                    'message' => 'Unknown gateway',
                ], 422);
        }

        $gateway->save();

        return response()->json([
            'status'  => true,
            'message' => $gateway->name.' settings saved successfully',
        ]);
    }

    // =========================
    // MANUAL PAYMENT (QR / CONTACT IMAGE / NOTE)
    // =========================
    private function updateManualConfig(Request $request, PaymentGateway $gateway)
    {
        $request->validate([
            'qr_code'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'contact_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'note'          => 'nullable|string',
        ]);

        $config = $gateway->config;

        $uploadPath = $_SERVER['DOCUMENT_ROOT'].'/uploads/payments';

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        // QR CODE
        if ($request->hasFile('qr_code')) {

            if (!empty($config['qr_code'])) {
                $old = $uploadPath.'/'.$config['qr_code'];
                if (file_exists($old)) unlink($old);
            }

            $qrName = time().'_qr.'.$request->qr_code->extension();
            $request->qr_code->move($uploadPath, $qrName);
            $config['qr_code'] = $qrName;
        }

        // CONTACT IMAGE
        if ($request->hasFile('contact_image')) {

            if (!empty($config['contact_image'])) {
                $old = $uploadPath.'/'.$config['contact_image'];
                if (file_exists($old)) unlink($old);
            }

            $contactName = time().'_contact.'.$request->contact_image->extension();
            $request->contact_image->move($uploadPath, $contactName);
            $config['contact_image'] = $contactName;
        }

        $config['note'] = $request->note;

        $gateway->config = $config;
    }
}
