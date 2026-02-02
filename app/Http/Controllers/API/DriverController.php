<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\DriverLocation;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function updateLocation(Request $request)
    {
        DriverLocation::updateOrCreate(
            ['driver_id' => $request->driver_id],
            ['lat' => $request->lat, 'lng' => $request->lng]
        );
        return response()->json(['message' => 'Location Updated']);
    }
    public function nearbyRides()
    {
        return Ride::where('status', 'pending')->get();
    }
    public function requestRide(Request $request)
    {
        $ride = Ride::find($request->ride_id);
        $ride->status = 'driver_requested';
        $ride->driver_id = $request->driver_id;
        $ride->save();
        return response()->json(['message' => 'Ride Requested']);
    }
    public function completeRide(Request $request)
    {
        $ride = Ride::find($request->ride_id);
        $ride->driver_completed = true;
        if ($ride->passenger_completed) {
            $ride->status = 'completed';
        }
        $ride->save();
        return response()->json(['message' => 'Driver Completed Ride']);
    }
}
