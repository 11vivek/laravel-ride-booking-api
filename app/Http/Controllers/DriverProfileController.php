<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Driver;
use Illuminate\Support\Facades\Mail;
use App\Models\Otp;
use App\Mail\DriverOtpMail;

class DriverProfileController extends Controller
{
    public function show()
    {
        $driver = Driver::where('email',Auth::user()->email)->first();
        return view('driver.profile',compact('driver'));
    }

    public function edit()
    {
        $driver = Driver::where('email',Auth::user()->email)->first();
        return view('driver.edit_profile',compact('driver'));
    }

    public function sendOtp()
    {
        $driver = Driver::where('email',Auth::user()->email)->first();

        $otp = rand(100000,999999);

        Otp::updateOrCreate(
            ['user_id'=>$driver->id],
            ['otp'=>$otp,'expires_at'=>now()->addMinutes(5)]
        );

        Mail::to($driver->email)->send(new DriverOtpMail($otp));

        return back()->with('success','OTP sent to email');
    }

    public function update(Request $req)
    {
        $driver = Driver::where('email',Auth::user()->email)->first();

        $otpRecord = Otp::where('user_id',$driver->id)
            ->where('otp',$req->otp)
            ->where('expires_at','>',now())
            ->first();

        if(!$otpRecord){
            return back()->withErrors('Invalid OTP');
        }

        $driver->update($req->only([
            'name','mobile','address','age','blood_group','nationality'
        ]));

        return redirect('/driver/dashboard')->with('success','Profile updated');
    }

}
