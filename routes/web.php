<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RideController;
use App\Http\Controllers\CustomerRideController;
use App\Http\Controllers\DriverRideController;
use App\Http\Controllers\TrafficController;
use App\Http\Controllers\OtpController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DriverAuthController;
use App\Http\Controllers\Admin\AdminDriverController;
use App\Http\Controllers\DriverDashboardController;
use App\Http\Controllers\DriverProfileController;


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
/* ADMIN */
// Route::get('/admin/rides', [RideController::class, 'index']);
// Route::get('/admin/rides/{id}', [RideController::class, 'show']);
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/rides', [RideController::class, 'index']);
    Route::get('/admin/rides/{id}', [RideController::class, 'show']);
    Route::post('/admin/ride/approve/{id}', [RideController::class, 'approve']);
});

/* CUSTOMER */
// Route::get('/ride/book', [CustomerRideController::class, 'create']);
// Route::post('/ride/book', [CustomerRideController::class, 'store']);
Route::middleware(['auth'])->group(function () {
    Route::get('/ride/book', [CustomerRideController::class, 'create']);
    Route::post('/ride/book', [CustomerRideController::class, 'store']);
    Route::post('/customer/ride/complete/{id}', [CustomerRideController::class, 'complete'])  ->name('customer.ride.complete');
    });

/* DRIVER */
// Route::get('/driver/rides', [DriverRideController::class, 'index']);
// Route::post('/driver/ride/confirm/{id}', [DriverRideController::class, 'confirm']);
Route::middleware(['role:driver'])->group(function () {
    Route::get('/driver/rides', [DriverRideController::class, 'index']);
    Route::post('/driver/ride/confirm/{id}', [DriverRideController::class, 'confirm']);
    Route::post('/driver/ride/complete/{id}', [DriverRideController::class, 'complete']);
});

/* COMPLETE RIDE */
// Route::post('/customer/ride/complete/{id}', [CustomerRideController::class, 'complete']);
// Route::post('/driver/ride/complete/{id}', [DriverRideController::class, 'complete']);

//Auth Simple
Route::get('/login/{role}', function ($role) {
    session(['role' => $role]);

    if ($role == 'customer') return redirect('/ride/book');
    if ($role == 'driver') return redirect('/driver/rides');
    if ($role == 'admin') return redirect('/admin/rides');
});

// Route::post('/admin/ride/approve/{id}', [RideController::class, 'approve']);

Route::get('/traffic-eta', [TrafficController::class, 'eta']);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/profile', function () {
    return view('profile');
})->name('profile')->middleware('auth');

Route::get('/verify-otp', function () {
    return view('auth.verify-otp');
});

Route::post('/verify-otp', [\App\Http\Controllers\Auth\OtpController::class, 'verify']);


/* OTP */
Route::get('/verify-otp', [OtpController::class, 'show'])->name('otp.form');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.verify');
Route::post('/resend-otp', [OtpController::class, 'resend'])->name('otp.resend');


//Payment

Route::post('/ride/book', [RideController::class, 'book']);

Route::get('/payment', [PaymentController::class, 'show']);
Route::post('/payment/initiate', [PaymentController::class, 'initiate']);

Route::post('/payment/success', [PaymentController::class, 'success']);
Route::post('/payment/failure', [PaymentController::class, 'failure']);
Route::get('/payment/cancel', [PaymentController::class, 'cancel']);

Route::post('/admin/send-invoice/{id}',[RideController::class,'sendInvoice']);




// DRIVER AUTH
Route::get('/driver/register',[DriverAuthController::class,'showRegister']);
Route::post('/driver/register',[DriverAuthController::class,'register']);

Route::get('/driver/verify',[DriverAuthController::class,'showVerify']);
Route::post('/driver/verify',[DriverAuthController::class,'verifyOtp']);

Route::get('/driver/waiting',[DriverAuthController::class,'waiting']);



Route::get('/admin/drivers',[AdminDriverController::class,'index']);
Route::get('/admin/driver/approve/{id}',[AdminDriverController::class,'approve']);
Route::get('/admin/driver/reject/{id}',[AdminDriverController::class,'reject']);


Route::get('/driver/check-status', [DriverAuthController::class,'checkStatus']);
Route::get('/driver/dashboard',[DriverDashboardController::class,'index']);
Route::get('/driver/profile',[DriverProfileController::class,'show']);


Route::get('/driver/profile/edit',[DriverProfileController::class,'edit']);
Route::post('/driver/profile/send-otp',[DriverProfileController::class,'sendOtp']);
Route::post('/driver/profile/update',[DriverProfileController::class,'update']);

Route::get('/driver/rides/history',[DriverDashboardController::class,'rideHistory']);

Route::post('/driver/toggle-status', 
    [DriverDashboardController::class,'toggleStatus']
)->middleware('auth:driver');

Route::post('/driver/toggle-online', [DriverDashboardController::class,'toggleOnline']);

