<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\UserWallet;

class SocialAuthController extends Controller
{
    /*
    =====================================
    ALLOWED PROVIDERS
    =====================================
    */

    protected $providers = ['google', 'facebook'];

    /*
    =====================================
    REDIRECT TO PROVIDER
    =====================================
    */

    public function redirect($provider)
    {
        if(!in_array($provider, $this->providers)){

            abort(404);
        }

        return Socialite::driver($provider)->redirect();
    }

    /*
    =====================================
    HANDLE CALLBACK
    =====================================
    */

    public function callback($provider)
    {
        if(!in_array($provider, $this->providers)){

            abort(404);
        }

        try{

            $socialUser = Socialite::driver($provider)->stateless()->user();

        }catch(\Exception $e){

            return redirect('/login')->with(
                'error',
                'Something went wrong while connecting to '.ucfirst($provider).'. Please try again.'
            );
        }

        $email = $socialUser->getEmail();

        if(empty($email)){

            return redirect('/login')->with(
                'error',
                ucfirst($provider).' did not share an email address. Please try a different login method.'
            );
        }

        $user = User::where('email', $email)->first();

        /*
        =====================================
        EXISTING USER
        =====================================
        */

        if($user){

            if($user->is_blocked){

                return redirect('/login')->with(
                    'error',
                    'Your account has been blocked by admin.'
                );
            }

        }else{

            /*
            =====================================
            NEW USER — SAME PATTERN AS regAction
            No phone number available from the
            provider, so it's left null here and
            collected on the verify-phone page.
            =====================================
            */

            $slug = Str::slug(
                $socialUser->getName() ?: Str::before($email, '@')
            ).'-'.rand(1000,9999);

            $pck = substr(
                md5(time().rand()),
                0,
                6
            );

            $user = User::create([

                'name' => $socialUser->getName() ?: $socialUser->getNickname(),

                'email' => $email,

                'phone' => null,

                'password' => Hash::make(Str::random(24)),

                'slug' => $slug,

                'pck' => $pck,

                'is_verified' => false

            ]);

            UserWallet::create([

                'user_id' => $user->id,

                'credits' => 0

            ]);
        }

        /*
        =====================================
        LOGIN
        =====================================
        */

        Auth::login($user, true);

        request()->session()->regenerate();

        /*
        =====================================
        GATE ON PHONE VERIFICATION
        Existing users who already have a phone
        (from normal registration, or a previous
        social-login verification) skip straight
        to the dashboard.
        =====================================
        */

        if(empty($user->phone)){

            return redirect('/verify-phone');
        }

        return redirect('/dashboard');
    }
}
