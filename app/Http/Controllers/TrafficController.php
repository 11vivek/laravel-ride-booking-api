<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TrafficController extends Controller
{
    public function eta(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'pLat' => 'required|numeric',
            'pLng' => 'required|numeric',
            'dLat' => 'required|numeric',
            'dLng' => 'required|numeric',
        ]);

        $key = config('services.google.maps_key');

        $url = "https://maps.googleapis.com/maps/api/distancematrix/json";

        $response = Http::get($url, [
            'origins' => $request->pLat . ',' . $request->pLng,
            'destinations' => $request->dLat . ',' . $request->dLng,
            'departure_time' => 'now',
            'traffic_model' => 'best_guess',
            'key' => $key,
        ]);

        if (!$response->successful()) {
            return response()->json([
                'error' => 'Google API failed'
            ], 500);
        }

        $data = $response->json();

        return response()->json([
            'duration_in_traffic' =>
                $data['rows'][0]['elements'][0]['duration_in_traffic']['value'] ?? null,

            'duration_text' =>
                $data['rows'][0]['elements'][0]['duration_in_traffic']['text'] ?? null,
        ]);
    }
}
