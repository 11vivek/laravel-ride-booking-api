<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ride;
use Illuminate\Support\Facades\Mail;
use App\Mail\RideInvoiceMail;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerRideController extends Controller
{
    // public function __construct()
    // {
    //     if (session('role') !== 'customer') {
    //         abort(403, 'Unauthorized');
    //     }
    // }
    public function create()
    {
        // $rides = Ride::where('passenger_id', 1)->get();
        $rides = Ride::where('passenger_id', auth()->id())
            ->whereIn('status', ['confirmed', 'completed'])
            ->orderBy('id', 'desc')
            ->get();
        return view('customer.book', compact('rides'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pickup_lat' => 'required',
            'pickup_lng' => 'required',
            'dest_lat' => 'required',
            'dest_lng' => 'required',
        ]);
        Ride::create([
            'passenger_id' => 1, // assume logged in customer
            'pickup_lat' => $request->pickup_lat,
            'pickup_lng' => $request->pickup_lng,
            'pickup_address'   => $request->pickup_address,
            'dest_lat' => $request->dest_lat,
            'dest_lng' => $request->dest_lng,
            'dest_address'     => $request->dest_address,
            'distance_km' => $request->distance_km,
            'fare_amount' => $request->fare_amount,
            'status' => 'pending'
        ]);
        
        return redirect('/ride/book')->with('success', 'Ride booked successfully');
    }
    public function complete($id)
    {
        // $ride = Ride::findOrFail($id);
        // ✅ Ride fetch karo (IMPORTANT)
        $ride = Ride::with('passenger')->findOrFail($id);
        if (!$ride) {
            return redirect()->back()->with('error','Ride not found');
        }

        $ride->update([
            'passenger_completed' => 1
        ]);

        $ride->passenger_completed = true;

        if ($ride->driver_completed) {
        $ride->update([
            'ride_status' => 'completed',
            'status' => 'completed',
            'completed_at' => now() // ⭐
        ]);
       
         if ($ride->driver_completed == 1) {
            $ride->ride_status = 'completed';
            $ride->status = 'completed';
            // 📧 Send invoice mail
            if ($ride->passenger && $ride->passenger->email) {
                Mail::to($ride->passenger->email)
                    ->send(new RideInvoiceMail($ride));
            }
            $pdf = Pdf::loadView('invoice', compact('ride'))
          ->setPaper('A4');
        }
        $ride->save();
        return back()->with('success', 'Customer marked ride completed');
    }
}
}