<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Models\Admin\Category;
use App\Mail\OtpMail;
use App\Models\UserWallet;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Twilio\Rest\Client;
class AuthController extends Controller
{
    /*
    =====================================
    VERIFY GOOGLE RECAPTCHA
    =====================================
    */
    private function verifyRecaptcha($token)
    {
        if(empty($token)){

            return false;

        }

        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret'   => config('services.recaptcha.secret_key'),
                'response' => $token,
            ]
        );

        return $response->json('success', false);
    }

    public function login(){

        $category=Category::withCount('ads')->orderBy('featured_order', 'asc')->limit(8)->get();


        return view('auth/login',
        [
            'category'=> $category,
        ]
        );
    }
    public function register(){

        $category=Category::withCount('ads')->orderBy('featured_order', 'asc')->limit(8)->get();

        return view('auth/register',
          [
            'category'=> $category,
        ]);
    }
    public function forget(){
        return view('auth/forget');
    }

public function regAction(Request $request)
{
    $validator = Validator::make($request->all(), [

        'name' => 'required|max:255',

        'email' => 'required|email|unique:users',

        'phone' => 'required|max:20',

        'password' => 'required|min:6'

    ]);

    if ($validator->fails()) {

        return response()->json([

            'status' => false,

            'errors' => $validator->errors()

        ]);
    }

    /*
    =====================================
    VERIFY RECAPTCHA
    =====================================
    */

    if(!$this->verifyRecaptcha($request->input('g-recaptcha-response'))){

        return response()->json([

            'status' => false,

            'errors' => [
                'captcha' => ['Please verify that you are not a robot.']
            ]

        ]);
    }

    /*
    =====================================
    GENERATE OTP
    =====================================
    */

    $otp = rand(100000,999999);
    $phoneOtp = rand(100000,999999);

    /*
    =====================================
    SAVE TEMP DATA IN SESSION
    =====================================
    */

   Session::put('register_data', [

    'name' => strip_tags($request->name),

    'email' => strip_tags($request->email),

    'phone' => strip_tags($request->phone),

    'password' => Hash::make($request->password),

    'otp' => $otp,

    'phone_otp' => $phoneOtp

]);

    /*
    =====================================
    SEND OTP
    =====================================
    */

    /*
=====================================
SEND EMAIL OTP
=====================================
*/

Mail::to($request->email)
    ->send(new OtpMail($otp));

/*
=====================================
SEND PHONE OTP
=====================================
*/

$twilio = new Client(
    config('services.twilio.sid'),
    config('services.twilio.token')
);
$phone = '+91' . preg_replace('/\D/', '', $request->phone);
$twilio->verify->v2
    ->services(config('services.twilio.verify_sid'))
    ->verifications
    ->create($phone, "sms");

return response()->json([

    'status' => true,

    'message' => 'OTP Sent Successfully'

]);
}
    public function verifyOtp(Request $request)
{

$data = session('register_data');
    /*
=====================================
EMPTY OTP CHECK
=====================================
*/

if(empty($request->otp)){

    return response()->json([

        'status' => false,

        'message' => 'Please enter Email OTP'

    ]);

}

if(empty($request->phone_otp)){

    return response()->json([

        'status' => false,

        'message' => 'Please enter Phone OTP'

    ]);

}

/*
=====================================
EMAIL OTP CHECK
=====================================
*/

if($data['otp'] != $request->otp){

    return response()->json([

        'status' => false,

        'message' => 'Invalid Email OTP'

    ]);

}



    if(!$data){

        return response()->json([

            'status' => false,

            'message' => 'Session expired'

        ]);

    }

    /*
    =====================================
    OTP CHECK
    =====================================
    */

    $twilio = new Client(
    config('services.twilio.sid'),
    config('services.twilio.token')
        );

        $verification = $twilio->verify->v2
            ->services(config('services.twilio.verify_sid'))
            ->verificationChecks
            ->create([
                "to" => '+91'.$data['phone'],
                "code" => $request->phone_otp
            ]);

        if($verification->status !== 'approved'){

            return response()->json([
                'status' => false,
                'message' => 'Invalid Phone OTP'
            ]);
        }

    /*
    =====================================
    SLUG
    =====================================
    */

    $slug =
        Str::slug($data['name'])
        .'-'.
        rand(1000,9999);

    /*
    =====================================
    PCK
    =====================================
    */

    $pck = substr(
        md5(time().rand()),
        0,
        6
    );

    /*
    =====================================
    CREATE USER
    =====================================
    */

    $user = User::create([

        'name' => $data['name'],

        'email' => $data['email'],

        'phone' => $data['phone'],

        'password' => $data['password'],

        'slug' => $slug,

        'pck' => $pck,

        'is_verified' => true

    ]);

    /*
    =====================================
    CREATE WALLET
    =====================================
    */

    UserWallet::create([

        'user_id' => $user->id,

        'credits' => 0

    ]);

    /*
    =====================================
    LOGIN
    =====================================
    */

    Auth::login($user);

    /*
    =====================================
    CLEAR SESSION
    =====================================
    */

    Session::forget('register_data');

    return response()->json([

        'status' => true,

        'redirect' => '/dashboard'

    ]);
}
public function resendOtp(Request $request)
{
    $data = session('register_data');

    if(!$data){

        return response()->json([

            'status' => false,

            'message' => 'Session expired'

        ]);

    }

    /*
    =====================================
    RATE LIMIT RESEND (MAX 3 PER 10 MIN)
    =====================================
    */

    $key = 'resend-otp|'.$data['email'].'|'.$request->ip();

    if(RateLimiter::tooManyAttempts($key,3)){

        $seconds = RateLimiter::availableIn($key);

        return response()->json([

            'status' => false,

            'message' => 'Too many resend attempts. Try again in '.$seconds.' seconds.'

        ]);

    }

    RateLimiter::hit($key,600);

    /*
    =====================================
    NEW EMAIL OTP
    =====================================
    */

    $otp = rand(100000,999999);

    $data['otp'] = $otp;

    session([
        'register_data' => $data
    ]);

    /*
    =====================================
    RESEND EMAIL OTP
    =====================================
    */

    Mail::to($data['email'])
        ->send(new OtpMail($otp));

    /*
    =====================================
    RESEND PHONE OTP
    =====================================
    */

    $twilio = new Client(
        config('services.twilio.sid'),
        config('services.twilio.token')
    );

    $twilio->verify->v2
        ->services(config('services.twilio.verify_sid'))
        ->verifications
        ->create(
            '+91'.$data['phone'],
            'sms'
        );

    return response()->json([

        'status' => true,

        'message' => 'Email & Phone OTP Resent Successfully'

    ]);
}
public function loginAct(Request $request)
{
    $request->validate([

        'email' => 'required|email',

        'password' => 'required'

    ]);

    // RATE LIMIT KEY

    $key = Str::lower(
        $request->email
    ).'|'.$request->ip();

    // MAX 5 ATTEMPTS

    if(RateLimiter::tooManyAttempts($key,5)){

        $seconds = RateLimiter::availableIn($key);

        return response()->json([

            'status' => false,

            'message' =>
            'Too many login attempts. Try again in '
            .$seconds.' seconds.'

        ],429);
    }

    // CHECK USER

    $user = User::where(
        'email',
        $request->email
    )->first();

    // BLOCKED CHECK

    if($user && $user->is_blocked){

        return response()->json([

            'status' => false,

            'message' =>
            'Your account has been blocked by admin.'

        ]);
    }

    // LOGIN ATTEMPT

    if(Auth::attempt([

        'email' => $request->email,

        'password' => $request->password

    ])){

        // CLEAR RATE LIMIT

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return response()->json([

            'status' => true,

            'redirect' => '/dashboard'

        ]);
    }

    // HIT RATE LIMIT

    RateLimiter::hit($key,60);

    return response()->json([

        'status' => false,

        'message' => 'Invalid credentials'

    ]);
}
    public function logout(Request $request)
        {

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

             return redirect('/');

        }
        public function forgotPasswordSendOtp(Request $request)
        {

            $validator = Validator::make($request->all(), [

                'email' => 'required|email'

            ]);

            if($validator->fails()){

                return response()->json([

                    'status' => false,
                    'message' => 'Valid email is required'

                ]);

            }

            /*
            =====================================
            RATE LIMIT (MAX 3 PER 10 MIN)
            COVERS BOTH THE INITIAL SEND AND RESENDS
            =====================================
            */

            $key = 'forgot-otp|'.Str::lower($request->email).'|'.$request->ip();

            if(RateLimiter::tooManyAttempts($key,3)){

                $seconds = RateLimiter::availableIn($key);

                return response()->json([

                    'status' => false,
                    'message' => 'Too many OTP requests. Try again in '.$seconds.' seconds.'

                ]);

            }

            /*
            =====================================
            VERIFY RECAPTCHA
            (only sent by the UI on the very first
            request of the flow; resends rely on the
            rate limiter above instead)
            =====================================
            */

            if($request->filled('g-recaptcha-response') && !$this->verifyRecaptcha($request->input('g-recaptcha-response'))){

                return response()->json([

                    'status' => false,
                    'message' => 'Please verify that you are not a robot.'

                ]);

            }

            RateLimiter::hit($key,600);

            $user = User::where('email', $request->email)->first();

            if(!$user){

                return response()->json([

                    'status' => false,
                    'message' => 'Email not found'

                ]);

            }

            $otp = rand(100000,999999);
            $user->update([

                'otp' => $otp

            ]);

            Mail::to($user->email)
                ->send(new OtpMail($otp));

            return response()->json([

                'status' => true,
                'message' => 'OTP sent successfully'

            ]);

        }
        public function verifyForgotOtp(Request $request)
{

    $validator = Validator::make($request->all(), [

        'email' => 'required|email',
        'otp' => 'required'

    ]);

    if($validator->fails()){

        return response()->json([

            'status' => false,
            'message' => 'All fields are required'

        ]);

    }

    $user = User::where('email', $request->email)
                ->where('otp', $request->otp)
                ->first();

    if(!$user){

        return response()->json([

            'status' => false,
            'message' => 'Invalid OTP'

        ]);

    }

    return response()->json([

        'status' => true,
        'message' => 'OTP verified'

    ]);

}
public function resetPassword(Request $request)
{

    $validator = Validator::make($request->all(), [

        'email' => 'required|email',
        'password' => 'required|min:6'

    ]);

    if($validator->fails()){

        return response()->json([

            'status' => false,
            'message' => 'Password minimum 6 characters required'

        ]);

    }

    $user = User::where('email', $request->email)->first();

    if(!$user){

        return response()->json([

            'status' => false,
            'message' => 'User not found'

        ]);

    }

    $user->update([

        'password' => Hash::make($request->password),
        'otp' => null

    ]);

    return response()->json([

        'status' => true,
        'message' => 'Password reset successful'

    ]);

}

public function sendPhoneOtp(Request $request)
{
    $request->validate([
        'phone' => 'required'
    ]);

    $twilio = new Client(
        config('services.twilio.sid'),
        config('services.twilio.token')
    );

    $twilio->verify->v2
        ->services(config('services.twilio.verify_sid'))
        ->verifications
        ->create($request->phone, "sms");

    return response()->json([
        'status' => true,
        'message' => 'OTP sent successfully'
    ]);
}
public function verifyPhoneOtp(Request $request)
{
    $request->validate([
        'phone' => 'required',
        'otp' => 'required'
    ]);

    $twilio = new Client(
        config('services.twilio.sid'),
        config('services.twilio.token')
    );

    $verification = $twilio->verify->v2
        ->services(config('services.twilio.verify_sid'))
        ->verificationChecks
        ->create([
            "to" => $request->phone,
            "code" => $request->otp
        ]);

    if($verification->status === 'approved'){

        return response()->json([
            'status' => true,
            'message' => 'Phone verified'
        ]);
    }

    return response()->json([
        'status' => false,
        'message' => 'Invalid OTP'
    ]);
}
}
