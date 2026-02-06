<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','name','email','mobile','address',
        'aadhar_file','dl_file',
        'blood_group','age','nationality','sex',
        'is_verified','status','approved_at','is_online'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
