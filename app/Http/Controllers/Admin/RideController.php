<?php

namespace App\Http\Controllers\Admin;
use App\Models\Ride;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\RideInvoiceMail;
use Illuminate\Support\Facades\Mail;

class RideController extends Controller
{
    // public function __construct()
    // {
    //     if (session('role') !== 'admin') {
    //         abort(403, 'Unauthorized');
    //     }
    // }
    public function index()
    {
        $rides = Ride::all();
        return view('admin.rides.index', compact('rides'));
    }
    public function show($id)
    {
        $ride = Ride::findOrFail($id);
        return view('admin.rides.show', compact('ride'));
    }
    public function approve($id)
    {
        $ride = Ride::findOrFail($id);
        $ride->status = 'assigned';
        $ride->driver_id = 2; // assume selected driver
        $ride->save();
        return back()->with('success', 'Ride approved by admin');
    }

    public function book(Request $req)
    {
        session([
            'ride' => [
                'pickup_address' => $req->pickup_address,
                'pickup_lat'    => $req->pickup_lat,
                'pickup_lng'     => $req->pickup_lng,
                'dest_address'   => $req->dest_address,
                'dest_lat'       => $req->dest_lat,
                'dest_lng'       => $req->dest_lng,
                'fare_amount'    => $req->fare_amount,
                'distance_km'    => $req->distance_km,
                'payment_mode'   => $req->payment_mode,
                'payment_status' => 'pending',
                'ride_status'    => 'assigned'
            ]
        ]);

        return redirect('/payment');
    }
    public function sendInvoice($id)
    {
        // $ride = Ride::findOrFail($id);
        $ride = Ride::with('passenger')->find($id);

        // Safety check
        if (!$ride) {
            return back()->with('error', 'Ride not found');
        }

        if ($ride->passenger && $ride->passenger->email) {
            Mail::to($ride->passenger->email)
            ->send(new RideInvoiceMail($ride));
        }

        return back()->with('success','Invoice Sent Successfully');
    }
}
