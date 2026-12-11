<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'appointment_id',
        'user_id',
        'order_id',
        'cf_order_id',
        'cf_final_order_id',
        'amount',
        'final_amount',
        'currency',
        'status',
        'final_amount_pay_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}