<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            $finduser = User::where('google_id', $user->id)->orWhere('email', $user->email)->first();

            if ($finduser) {
                if (!$finduser->google_id) {
                    $finduser->update(['google_id' => $user->id, 'avatar' => $user->avatar]);
                }
                Auth::login($finduser);
                
                if ($finduser->isAdmin()) return redirect()->route('admin.dashboard');
                if ($finduser->isCourier()) return redirect()->route('courier.dashboard');
                return redirect()->intended('/');
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'avatar' => $user->avatar,
                    'password' => encrypt('123456dummy') // or null if you allow passwordless
                ]);

                Auth::login($newUser);
                
                if ($newUser->isAdmin()) return redirect()->route('admin.dashboard');
                if ($newUser->isCourier()) return redirect()->route('courier.dashboard');
                return redirect()->intended('/');
            }
        } catch (Exception $e) {
            return redirect('login')->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
