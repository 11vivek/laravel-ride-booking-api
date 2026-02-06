<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Otp extends Model
{
    use HasFactory;

    protected $table = 'otps';

    protected $fillable = [
        'user_id',
        'otp',
        'expires_at',
        'attempts',
        'channel'
    ];
    protected $dates = ['expires_at'];

    public function isExpired()
    {
        return Carbon::now()->gt($this->expires_at);
    }

    /* =========================
       RELATIONSHIP
    ========================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* =========================
       HELPERS
    ========================= */

    public function incrementAttempts()
    {
        $this->increment('attempts');
    }
}