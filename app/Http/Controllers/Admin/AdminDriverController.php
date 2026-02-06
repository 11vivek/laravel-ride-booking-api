<?php

namespace App\Http\Controllers\Admin;
use App\Models\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::latest()->get();
        return view('admin.drivers',compact('drivers'));
    }

    public function approve($id)
    {
        

        // $ride = Ride::findOrFail($id);
         $driver = Driver::findOrFail($id);

        // ✅ Step 1: Online driver dhundo
    $driver = Driver::where('is_online',1)
        ->where('status','approved') // admin approved
        ->orderByRaw('RAND()')
        ->first();

    // ❌ Agar koi driver online nahi hai
    if(!$driver){
        return back()->withErrors('No online driver available');
    }

    Driver::find($id)->update([
            'status'=>'approved',
            'approved_at'=>now()
        ]);

        return back()->with('success','Driver Approved');
    }

    public function reject($id)
    {
        Driver::find($id)->update(['status'=>'rejected']);
        return back();
    }
}
