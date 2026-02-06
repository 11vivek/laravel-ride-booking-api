<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ride;
use App\Mail\RideInvoiceMail;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Driver;
use App\Models\User;

class DriverRideController extends Controller
{
    // public function __construct()
    // {
    //     if (session('role') !== 'driver') {
    //         abort(403, 'Unauthorized');
    //     }
    // }
    public function index()
    {
        $rides = Ride::whereIn('status', ['assigned', 'confirmed'])
                     ->orderBy('id', 'desc')
                     ->get();

        return view('driver.rides', compact('rides'));
    }

    /* =========================
       CONFIRM RIDE
    ========================== */
    public function confirm($id)
    {
        $ride = Ride::findOrFail($id);

        if ($ride->status !== 'assigned') {
            return back()->with('success', 'Ride already confirmed');
        }

        $ride->update([
            'driver_id' => session('driver_id', 1), // temporary
            'status'    => 'confirmed',
            'ride_status' => 'ongoing'
        ]);

        return back()->with('success', 'Ride accepted successfully');
    }
       /* =========================
       COMPLETE RIDE
    ========================== */
    public function complete($id)
    {
        // $ride = Ride::findOrFail($id);
        $ride = Ride::with('passenger')->findOrFail($id);

        if (!$ride) {
            return back()->with('error','Ride not found');
        }

        if ($ride->status !== 'confirmed') {
            return back()->with('success', 'Ride already completed');
        }

        $ride->update([
            'driver_completed' => 1,
            'completed_at' => now()   // ⭐ MOST IMPORTANT
        ]);

        // If passenger also completed
        if ($ride->passenger_completed) {
            $ride->update(['status' => 'completed',  'ride_status' => 'completed']);
        }

        if ($ride->passenger_completed == 1) {
            $ride->ride_status = 'completed';
            $ride->status = 'completed';

            if ($ride->passenger && $ride->passenger->email) {
                Mail::to($ride->passenger->email)
                    ->send(new RideInvoiceMail($ride));
            }
        $pdf = Pdf::loadView('invoice', compact('ride'))
          ->setPaper('A4');
        }

        return back()->with('success', 'Ride completed successfully');
    }
}
