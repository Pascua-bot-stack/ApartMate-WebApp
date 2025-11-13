<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{

    /**

     * Create a new controller instance.

     *

     * @return void

     */

    public function redirectToGoogle()
    {

        return Socialite::driver('google')->redirect();
    }

    /**

     * Create a new controller instance.

     *

     * @return void

     */

    public function handleGoogleCallback()
    {

        try {

            $user = Socialite::driver('google')->user();

            $finduser = User::where('google_id', $user->id)->first();

            if ($finduser) {

                Auth::login($finduser);

                return redirect('/home');
            } else {

                $newUser = User::create([

                    'name' => $user->name,

                    'email' => $user->email,

                    'google_id' => $user->id,

                    'password' => Hash::make('11223344'),

                    'role_id' => 3,

                    'nid' => uniqid(),
                    
                    'contact' => uniqid(),

                    'username' => \Illuminate\Support\Str::slug($user->name) . uniqid(),

                ]);

                Auth::login($newUser);

                return redirect('/home');
            }
        } catch (Exception $e) {
            \Log::error('Google login error: '.$e->getMessage());
            return redirect('/login')->withErrors('OAuth failed. Please try again.');
        }
    }
}
