<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Ride extends Model
{
        protected $fillable = [
        'passenger_id',
        'driver_id',
        'pickup_lat',
        'pickup_lng',
        'pickup_address',
        'dest_lat',
        'dest_lng',
        'dest_address',
        'distance_km',
        'fare_amount',
        'status',
        'passenger_completed',
        'driver_completed',
        'payment_mode',
        'payment_status',
        'ride_status'
    ];
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    
    // 🔥 ADD THIS RELATION
    // 🚖 Passenger relation (IMPORTANT)
    public function passenger()
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    use HasFactory;
}
