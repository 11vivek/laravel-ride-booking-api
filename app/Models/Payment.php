<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'user_id',
        'ride_id',  
        'gateway',
        'gateway_order_id',
        'transaction_id',
        'method',
        'amount',
        'currency',
        'status',
        'payload',
    ];

    /**
     * Type casting
     */
    protected $casts = [
        'amount'  => 'float',
        'payload' => 'array',
    ];

    /**
     * Default attributes
     */
    protected $attributes = [
        'currency' => 'INR',
        'status'   => 'pending',
    ];

    /* ======================
       RELATIONSHIPS
    ====================== */

    /**
     * Payment belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Payment belongs to a Ride
     */
    public function ride()
    {
        return $this->belongsTo(Ride::class);
    }

    /* ======================
       HELPERS (OPTIONAL)
    ====================== */

    public function isSuccess()
    {
        return $this->status === 'success';
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }
}
