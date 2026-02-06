<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Driver;
use App\Models\Ride;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Illuminate\Http\Request;

class DriverDashboardController extends Controller
{
    private function getDriver()
    {
        // First try by user_id (recommended)
        $driver = Driver::where('user_id', auth()->id())->first();

        // Fallback → old drivers jo email se bane the
        if (!$driver) {
            $driver = Driver::where('email', auth()->user()->email)->first();
        }

        return $driver;
    }
    public function index()
    {
        // $driver = Driver::where('email',Auth::user()->email)->first();

        // $user = auth()->user();

    // driver record fetch karo
    // $driver = Driver::where('user_id', $user->id)->first();

    // // agar driver record nahi hai → logout
    // if (!$driver) {
    //     return redirect('/driver/waiting');
    // }
$driver = $this->getDriver();

    // agar driver record nahi mila → waiting page
    if (!$driver) {
        return redirect('/driver/waiting');
    }
        // Total completed rides
        $totalRides = Ride::where('driver_id',$driver->id)
            ->where('status','completed')
            ->where('ride_status','completed')
            ->count();
        // Total earnings
        $totalEarnings = Ride::where('driver_id',$driver->id)
            ->where('status','completed')
            ->where('ride_status','completed')
            ->sum('fare_amount');

        // last 20 completed rides of this driver
        $recentRides = Ride::where('driver_id',$driver->id)
            ->where('status','completed')
            ->where('ride_status','completed')
            ->orderBy('id','desc')
            ->take(20)
            ->get();

        /* ===============================
   MONTHLY EARNINGS CHART DATA
================================ */

        $monthlyData = Ride::select(
                DB::raw("SUM(fare_amount) as total"),
                DB::raw("MONTH(created_at) as month")
            )
            ->where('driver_id',$driver->id)
            ->where('status','completed')
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->pluck('total','month');

        $todayEarnings = Ride::where('driver_id',$driver->id)
            ->where('status','completed')
            ->whereDate('completed_at', now())
            ->sum('fare_amount');

        
        return view('driver.dashboard',compact('driver','recentRides','totalRides','totalEarnings','monthlyData','todayEarnings'));
    }

    /* ===============================
       VIEW MORE (ALL RIDES PAGINATION)
    =============================== */
    public function rideHistory()
    {
        $driver = Driver::where('email',Auth::user()->email)->first();

        $rides = Ride::where('driver_id',$driver->id)
            ->where('status','completed')
            ->orderBy('id','desc')
            ->paginate(10);

        return view('driver.ride_history',compact('rides'));
    }
    public function toggleStatus(Request $request)
    {
        $driver = auth()->guard('driver')->user();

        $driver->is_online = !$driver->is_online;
        $driver->save();

        return response()->json([
            'status' => $driver->is_online ? 'online' : 'offline'
        ]);
    }

    // public function toggleOnline()
    // {
    //     $driver = Driver::where('user_id', auth()->id())->first();

    //     if (!$driver) {
    //         return response()->json(['status'=>false]);
    //     }

    //     $driver->is_online = !$driver->is_online;
    //     $driver->save();

    //     return response()->json([
    //         'status'=>true,
    //         'is_online'=>$driver->is_online
    //     ]);
    // }

    public function toggleOnline()
{
    $driver = $this->getDriver();

    if (!$driver) {
        return response()->json(['status'=>false]);
    }

    $driver->is_online = !$driver->is_online;
    $driver->save();

    return response()->json([
        'status'=>true,
        'is_online'=>$driver->is_online
    ]);
}



}
