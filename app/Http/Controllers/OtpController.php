<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Otp;
use App\Services\OtpService;

class OtpController extends Controller
{
    // 🔐 OTP PAGE
    public function show()
    {
        if (!session('otp_user_id')) {
            return redirect('/login');
        }

        return view('auth.verify-otp');
    }

    // ✅ VERIFY OTP
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $userId = session('otp_user_id');
        if (!$userId) abort(403);

        $otp = Otp::where('user_id', $userId)->first();
        if (!$otp) {
            return back()->withErrors(['otp' => 'OTP not found']);
        }

        // ⏱ Expiry check
        if ($otp->expires_at->isPast()) {
            return back()->withErrors(['otp' => 'OTP expired']);
        }

        // 🔒 Attempt limit
        if ($otp->attempts >= 3) {
            return back()->withErrors(['otp' => 'Too many attempts']);
        }

        // ❌ Wrong OTP
        if ($request->otp != $otp->otp) {
            $otp->increment('attempts');
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        // ✅ OTP SUCCESS
        Auth::loginUsingId($otp->user_id);

        $otp->delete(); // clean OTP
        session()->forget('otp_user_id');

        return redirect('/ride/book');
    }

    // 🔁 RESEND OTP
    public function resend()
{
    $userId = session('otp_user_id');
    if (!$userId) {
        return redirect('/login');
    }

    $user = User::findOrFail($userId);
    if (!$user) return redirect('/login');
    // 🔁 Generate / Update OTP safely
    $otp = Otp::updateOrCreate(
        ['user_id' => $user->id],   // condition
        [
            'otp'        => rand(100000, 999999),
            'expires_at' => Carbon::now()->addMinutes(5),
            'attempts'   => 0,
        ]
    );

    // 📧 Send OTP
    Mail::raw("Your OTP is: {$otp->otp}", function ($msg) use ($user) {
        $msg->to($user->email)->subject('Your Login OTP');
    });

    return back()->with('success', 'New OTP sent successfully');
}

}
