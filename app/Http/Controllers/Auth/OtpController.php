<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Otp;

class OtpController extends Controller
{
    // public function verify(Request $request)
    // {
    //     $request->validate([
    //         'otp' => 'required|digits:6'
    //     ]);

    //     $user = User::find(session('otp_user_id'));

    //     if (!$user) {
    //         return redirect('/login')->withErrors('Session expired');
    //     }

    //     if (
    //         $user->otp === $request->otp &&
    //         Carbon::now()->lessThan($user->otp_expires_at)
    //     ) {
    //         // Clear OTP
    //         $user->otp = null;
    //         $user->otp_expires_at = null;
    //         $user->save();

    //         Auth::login($user);

    //         return redirect('/ride/book');
    //     }

    //     return back()->withErrors('Invalid or expired OTP');
    // }
    public function verify(Request $request)
{
    $request->validate([
        'otp' => 'required|digits:6'
    ]);

    $otpRow = Otp::where('user_id', session('otp_user_id'))->first();

    if (!$otpRow) {
        return redirect('/login');
    }

    if ($otpRow->isExpired()) {
        return back()->withErrors(['otp' => 'OTP expired']);
    }

    if ($otpRow->attempts >= 3) {
        return back()->withErrors(['otp' => 'Too many attempts']);
    }

    if ($request->otp != $otpRow->otp) {
        $otpRow->increment('attempts');
        return back()->withErrors(['otp' => 'Invalid OTP']);
    }

    // ✅ SUCCESS
    Auth::login($otpRow->user);
    $otpRow->delete();
    session()->forget('otp_user_id');

    return redirect('/ride/book');
}
}
