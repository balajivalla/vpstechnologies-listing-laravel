<?php

namespace App\Models;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorAvailability extends Model
{
    protected $table = 'vendor_availabilities';

    protected $fillable = [
        'vendor_id',
        'day_of_week',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'session_type',
        'is_active',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function appointments()
    {
        return $this->hasMany(
            Appointment::class,
            'invitee_id',   // appointments.invitee_id = vendor
            'vendor_id'     // vendor_availabilities.vendor_id
        )->whereColumn(
            'appointments.start_date',
            'vendor_availabilities.start_date'
        );
    }
}