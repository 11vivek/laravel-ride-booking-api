<?php

namespace App\Http\Controllers;
use App\Models\Driver;
use App\Models\Otp;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Models\Ride;
use App\Models\User;

use Illuminate\Http\Request;

class DriverAuthController extends Controller
{
    public function showRegister()
    {
        return view('driver.register');
    }
    public function register(Request $req)
    {
        $req->validate([
            'name' => 'required',
            'email' => 'required|email|unique:drivers',
            'mobile' => 'required|digits:10|unique:drivers',
            'address' => 'required',
            'aadhar_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'dl_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'blood_group' => 'required',
            'age' => 'required|integer|min:18',
        ]);
         // upload files
        $aadhar = $req->file('aadhar_file')->store('drivers','public');
        $dl     = $req->file('dl_file')->store('drivers','public');

        $driver = Driver::create([
        'user_id' => Auth::id(),      
        'name'=>$req->name,
        'email'=>$req->email,
        'mobile'=>$req->mobile,
        'address'=>$req->address,
        'blood_group'=>$req->blood_group,
        'age'=>$req->age,
        'nationality'=>$req->nationality,
        'sex'=>$req->sex,
        'aadhar_file'=>$aadhar,
        'dl_file'=>$dl,
    ]);
    // OTP generate
    $otp = rand(100000,999999);

    Otp::create([
        'user_id'=>$driver->id,
        'otp'=>$otp,
        'expires_at'=>now()->addMinutes(5),
        'channel'=>'email'
    ]);
    Mail::raw("Your Driver OTP: $otp", function($msg) use($driver){
        $msg->to($driver->email)->subject('Driver OTP');
    });

    session(['driver_verify_id'=>$driver->id]);

    return redirect('/driver/verify');
    }


    public function showVerify()
    {
        return view('driver.verify');
    }

    public function verifyOtp(Request $req)
    {
        $driverId = session('driver_verify_id');

        $otp = Otp::where('user_id',$driverId)
            ->where('otp',$req->otp)
            ->first();

        if(!$otp){
            return back()->withErrors('Invalid OTP');
        }

        Driver::where('id',$driverId)->update([
            'is_verified'=>1
        ]);

        return redirect('/driver/waiting');
    }
    public function waiting()
    {
        return view('driver.waiting');
    }
    public function checkStatus()
    {
        $driver = Driver::where('email', Auth::user()->email)->first();

        if ($driver && $driver->status == 'approved') {
            return response()->json(['approved' => true]);
        }

        return response()->json(['approved' => false]);
    }

}