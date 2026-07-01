<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PhoneVerificationController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|min:10|max:15'
        ]);

        $otp = rand(100000,999999);

        $user = Auth::user();

        $user->otp = $otp;
        $user->save();

        /*
        Yaha SMS API lagao
        Example:
        MSG91 / Fast2SMS / Twilio
        */

        return response()->json([
            'status' => true,
            'otp' => $otp // testing ke liye
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required',
            'phone' => 'required'
        ]);

        $user = Auth::user();

        if($user->otp == $request->otp)
        {
            $user->phone = $request->phone;
            $user->is_verified = 1;
            $user->otp = null;
            $user->save();

            return response()->json([
                'status' => true
            ]);
        }

        return response()->json([
            'status' => false
        ]);
    }
}