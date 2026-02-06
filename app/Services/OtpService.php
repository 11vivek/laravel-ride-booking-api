<?php

namespace App\Services;

use App\Models\Otp;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class OtpService
{
    public static function generate($user, $channel = 'sms')
    {
        $otp = rand(100000, 999999);

        // save in otp table
        Otp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'otp' => $otp,
                'channel'    => $channel, // ✅ VERY IMPORTANT
                'expires_at' => Carbon::now()->addMinutes(5),
                'attempts' => 0
            ]
        );

        // 📧 EMAIL OTP
        if ($channel === 'email') {
            Mail::raw("Your OTP is: $otp", function ($msg) use ($user) {
                $msg->to($user->email)->subject('Login OTP');
            });
        }

        // 📱 SMS OTP
        if ($channel === 'sms' && $user->mobile) {

            $mobile = preg_replace('/\D/', '', $user->mobile); // clean number

            $response = Http::withHeaders([
                'authorization' => env('FAST2SMS_API_KEY'),
                'accept' => 'application/json'
            ])->post('https://www.fast2sms.com/dev/bulkV2', [
                'route' => 'otp',
                'sender_id' => 'TXTIND',
                'message' => "Your Ride Booking OTP is $otp",
                'language' => 'english',
                'numbers' => $mobile
            ]);

            \Log::info('FAST2SMS OTP RESPONSE', [
                'mobile' => $mobile,
                'response' => $response->json()
            ]);
        }
    }
}

