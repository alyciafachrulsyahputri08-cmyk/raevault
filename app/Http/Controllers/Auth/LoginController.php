<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    protected function validateLogin(\Illuminate\Http\Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
            'g-recaptcha-response' => 'required',
        ], [
            'g-recaptcha-response.required' => 'Silakan centang kotak "I\'m not a robot".',
        ]);

        // Verify reCAPTCHA with Google API (withoutVerifying bypasses SSL issues on localhost)
        try {
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]);

            if ($response->successful() && !$response->json('success')) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'g-recaptcha-response' => ['Verifikasi reCAPTCHA gagal, silakan coba lagi.'],
                ]);
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // If Google API is unreachable (network issue), allow login to proceed
            \Illuminate\Support\Facades\Log::warning('reCAPTCHA verification skipped: ' . $e->getMessage());
        }
    }

    protected function authenticated(\Illuminate\Http\Request $request, $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isCourier()) {
            return redirect()->route('courier.dashboard');
        }

        return redirect()->route('shop.index');
    }
}
