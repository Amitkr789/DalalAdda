<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Twilio\Rest\Client;

class MobileVerificationController extends Controller
{
    /*
    =====================================
    SHOW VERIFY PAGE
    If phone already set (e.g. normal email
    signup, or already verified earlier),
    skip straight to dashboard.
    =====================================
    */

    public function show()
    {
        if (Auth::user()->phone) {

            return redirect('/dashboard');
        }

        return view('auth.verify-phone');
    }

    /*
    =====================================
    SEND OTP
    =====================================
    */

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'phone' => 'required|digits:10|unique:users,phone'

        ]);

        if ($validator->fails()) {

            return response()->json([

                'status' => false,

                'message' => $validator->errors()->first()

            ]);
        }

        $twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $twilio->verify->v2
            ->services(config('services.twilio.verify_sid'))
            ->verifications
            ->create('+91'.$request->phone, 'sms');

        return response()->json([

            'status' => true,

            'message' => 'OTP sent successfully'

        ]);
    }

    /*
    =====================================
    VERIFY OTP + SAVE PHONE ON USER
    =====================================
    */

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'phone' => 'required|digits:10|unique:users,phone',

            'otp' => 'required'

        ]);

        if ($validator->fails()) {

            return response()->json([

                'status' => false,

                'message' => $validator->errors()->first()

            ]);
        }

        $twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );

        $verification = $twilio->verify->v2
            ->services(config('services.twilio.verify_sid'))
            ->verificationChecks
            ->create([

                'to' => '+91'.$request->phone,

                'code' => $request->otp

            ]);

        if ($verification->status !== 'approved') {

            return response()->json([

                'status' => false,

                'message' => 'Invalid OTP'

            ]);
        }

        $user = Auth::user();

        $user->phone = $request->phone;

        $user->is_verified = true;

        $user->save();

        return response()->json([

            'status' => true,

            'redirect' => '/dashboard'

        ]);
    }
}
