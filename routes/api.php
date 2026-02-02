<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\PassengerController;
use App\Http\Controllers\API\DriverController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('passenger/create-ride', [PassengerController::class, 'createRide']);
Route::post('passenger/approve-driver', [PassengerController::class, 'approveDriver']);
Route::post('passenger/complete-ride', [PassengerController::class, 'completeRide']);

Route::post('driver/update-location', [DriverController::class, 'updateLocation']);
Route::get('driver/nearby-rides', [DriverController::class, 'nearbyRides']);
Route::post('driver/request-ride', [DriverController::class, 'requestRide']);
Route::post('driver/complete-ride', [DriverController::class, 'completeRide']);
