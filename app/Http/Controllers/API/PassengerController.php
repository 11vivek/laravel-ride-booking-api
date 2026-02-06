<?php

namespace App\Http\Controllers\API;
use App\Models\Ride;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Driver;

use App\Http\Controllers\Controller;

class PassengerController extends Controller
{
    public function createRide(Request $request)
    {
        return Ride::create($request->all());
    }
    public function approveDriver(Request $request)
    {
        $ride = Ride::find($request->ride_id);
        $ride->driver_id = $request->driver_id;
        $ride->status = 'approved';
        $ride->save();
        return response()->json(['message' => 'Driver Approved']);
    }
    public function completeRide(Request $request)
    {
        $ride = Ride::find($request->ride_id);
        $ride->passenger_completed = true;
        if ($ride->driver_completed) {
            $ride->status = 'completed';
        }
        $ride->save();
        return response()->json(['message' => 'Passenger Completed Ride']);
    }
}
