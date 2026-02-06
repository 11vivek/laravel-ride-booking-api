<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use App\Models\Ride;
use App\Models\Payment;
use Illuminate\Http\Request;
use Razorpay\Api\Errors\SignatureVerificationError;


class PaymentController extends Controller
{
    /* =========================
       SHOW PAYMENT PAGE
    ========================== */
    public function show()
    {
        if (!session()->has('ride')) {
            return redirect('/ride/book');
        }

        return view('payment');
    }

    /* =========================
       INITIATE PAYMENT
    ========================== */
    public function initiate(Request $req)
    {
        $req->validate([
            'method' => 'required|in:cash,upi'
        ]);

        return $req->method === 'cash'
            ? $this->cashPayment()
            : $this->razorpayPayment();
    }

    /* =========================
       CASH PAYMENT
    ========================== */
    private function cashPayment()
    {
        $rideData = session('ride');

        // ✅ RIDES TABLE → passenger_id
        $ride = Ride::create([
            'passenger_id'   => auth()->id(),   // 🔥 FIX
            'pickup_address' => $rideData['pickup_address'],
            'pickup_lat'     => $rideData['pickup_lat'],
            'pickup_lng'     => $rideData['pickup_lng'],
            'dest_address'   => $rideData['dest_address'],
            'dest_lat'       => $rideData['dest_lat'],
            'dest_lng'       => $rideData['dest_lng'],
            'fare_amount'    => $rideData['fare_amount'],
            'distance_km'    => $rideData['distance_km'],
            'payment_mode'   => 'cash',
            'payment_status' => 'unpaid',
            'ride_status'    => 'created'
        ]);

        // ✅ PAYMENTS TABLE → user_id + amount
        Payment::create([
            'ride_id' => $ride->id,
            'user_id' => auth()->id(),
            'amount'  => $rideData['fare_amount'], // 🔥 FIX
            'method'  => 'cash',
            'status'  => 'pending',
            'payload' => json_encode(['type' => 'offline'])
        ]);

        session()->forget('ride');

        return redirect('/ride/status/' . $ride->id);
    }

    /* =========================
       RAZORPAY PAYMENT
    ========================== */
    private function razorpayPayment()
    {
        $rideData = session('ride');

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        // 🔥 Razorpay expects "amount", not fare_amount
        $order = $api->order->create([
            'amount'   => $rideData['fare_amount'] * 100,
            'currency' => 'INR'
        ]);

        Payment::create([
            'user_id'        => auth()->id(),
            'amount'         => $rideData['fare_amount'], // 🔥 FIX
            'method'         => 'upi',
            'transaction_id' => $order['id'],
            'status'         => 'pending',
            'payload'        => json_encode($order)
        ]);

        session(['razorpay_order_id' => $order['id']]);

        return view('razorpay', compact('order', 'rideData'));
    }

    /* =========================
       PAYMENT SUCCESS
    ========================== */
    public function success(Request $req)
    {
        if (!session()->has('ride')) {
            return redirect('/ride/book');
        }

        $rideData = session('ride');

        $ride = Ride::create([
            'passenger_id'   => auth()->id(),
            'pickup_address' => $rideData['pickup_address'],
            'pickup_lat'     => $rideData['pickup_lat'],
            'pickup_lng'     => $rideData['pickup_lng'],
            'dest_address'   => $rideData['dest_address'],
            'dest_lat'       => $rideData['dest_lat'],
            'dest_lng'       => $rideData['dest_lng'],
            'fare_amount'    => $rideData['fare_amount'],
            'distance_km'    => $rideData['distance_km'],
            'payment_mode'   => 'upi',
            'payment_status' => 'paid',
            'ride_status'    => 'pending'
        ]);

        Payment::where('transaction_id', session('razorpay_order_id'))
            ->update([
                'ride_id'        => $ride->id,
                'status'         => 'success',
                'transaction_id'=> $req->razorpay_payment_id
            ]);

        session()->forget(['ride', 'razorpay_order_id']);
        return redirect('/ride/book')->with('success','UPI Payment Successful 🎉');

        // return redirect('/ride/status/' . $ride->id);
    }

    /* =========================
       PAYMENT FAILURE
    ========================== */
    public function failure()
    {
        Payment::where('transaction_id', session('razorpay_order_id'))
            ->update(['status' => 'failed']);

        return redirect('/payment')->withErrors('Payment Failed');
    }

    /* =========================
       PAYMENT CANCEL
    ========================== */
    public function cancel()
    {
        Payment::where('transaction_id', session('razorpay_order_id'))
            ->update(['status' => 'failed']);

        return redirect('/payment')->withErrors('Payment Cancelled');
    }
}
