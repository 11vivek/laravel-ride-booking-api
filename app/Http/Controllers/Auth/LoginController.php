<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\OtpService;
use App\Models\User;

class LoginController extends Controller
{
    protected $redirectTo = '/ride/book';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * LOGIN with EMAIL + PASSWORD
     * then OTP verification
     */
    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required'
    //     ]);

    //     // Step 1: normal credential check
    //     if (!Auth::attempt($request->only('email', 'password'))) {
    //         return back()->withErrors([
    //             'email' => 'Invalid email or password'
    //         ]);
    //     }

    //     // Step 2: user mil gaya
    //     $user = Auth::user();

    //     // Step 3: generate OTP (mail / SMS)
    //     OtpService::generate($user);

    //     // Step 4: logout until OTP verified
    //     Auth::logout();

    //     // Step 5: store user id for OTP verification
    //     session(['otp_user_id' => $user->id]);

    //     return redirect('/verify-otp');
    // }

    public function login(Request $request)
{
    $request->validate([
        'login' => 'required'
    ]);

    $login = $request->login;

    $user = is_numeric($login)
        ? User::where('mobile', $login)->first()
        : User::where('email', $login)->first();

    if (!$user) {
        return back()->withErrors(['login' => 'User not found']);
    }

    // Decide channel
    $channel = is_numeric($login) ? 'sms' : 'email';

    OtpService::generate($user, $channel);

    session(['otp_user_id' => $user->id]);

    return redirect('/verify-otp');
}


    /**
     * LOGOUT
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }
}
