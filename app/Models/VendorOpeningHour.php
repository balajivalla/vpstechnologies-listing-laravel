<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorOpeningHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'date',
        'day_of_week',
        'open_time',
        'close_time',
        'is_closed',
    ];

    /**
     * Relationship: each opening hour belongs to a user (vendor).
     */
    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}