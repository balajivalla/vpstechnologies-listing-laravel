<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $fillable = ['email', 'phone', 'otp_code', 'expires_at'];
    protected $casts = ['expires_at' => 'datetime'];
}