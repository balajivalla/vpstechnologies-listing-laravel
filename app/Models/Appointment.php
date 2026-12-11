<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Stage Constants (Business Workflow State)
    |--------------------------------------------------------------------------
    */

    public const LEAD_CREATED = 0;

    public const VENDOR_CONFIRMED = 1;
    public const USER_CONFIRMED = 2;

    public const REJECTED_BY_VENDOR = 3;
    public const REJECTED_BY_USER = 4;

    /*
    |--------------------------------------------------------------------------
    | Booted Method (Auto Sync Status Column)
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::saving(function ($appointment) {

            $appointment->status = match ($appointment->confirmation_stage) {

                self::LEAD_CREATED =>
                    'Pending (Invited)',

                self::VENDOR_CONFIRMED =>
                    'Pending (Invited by vendor)',

                self::USER_CONFIRMED =>
                    'Confirmed',

                self::REJECTED_BY_VENDOR =>
                    'Rejected (by vendor)',

                self::REJECTED_BY_USER =>
                    'Rejected (by user)',

                default =>
                    'Unknown'
            };
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Mass Assignable Fields
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'uuid',
        'uid',

        'invitee_id',
        'inviter_id',

        'linkable_type',
        'linkable_id',

        'start_date',
        'end_date',
        'start_time',
        'end_time',

        'is_entire_day',

        'confirmation_stage',
        'status',

        'title',
        'description',
        'location',
        'sequence',

        'booking_requested_on',
        'payment_due_on',

        'event_address_line1',
        'event_address_line2',
        'event_area',
        'event_city',
        'event_state',
        'event_landmark',

        'session_type',

        'order_id',
        'customer_message',

        'payment_status',
        'paid_at',

        'first_payment',
        'final_payment',
        'final_payment_status',
        'final_payment_paid_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'booking_requested_on' => 'datetime',
        'payment_due_on' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function vendor()
    {
        return $this->belongsTo(User::class, 'invitee_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class, 'linkable_id');
    }

    public function listingMessages()
    {
        return $this->hasMany(
            ListingMessage::class,
            'appointment_uid',
            'uid'
        );
    }

    public function linkable()
    {
        return $this->morphTo();
    }

    public function messages()
    {
        return $this->hasMany(
            ListingMessage::class,
            'appointment_uid',
            'uid'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Workflow Helper Methods
    |--------------------------------------------------------------------------
    */

    public function isLeadCreated(): bool
    {
        return $this->confirmation_stage === self::LEAD_CREATED;
    }

    public function isVendorApproved(): bool
    {
        return $this->confirmation_stage === self::VENDOR_CONFIRMED;
    }

    public function isUserApproved(): bool
    {
        return $this->confirmation_stage === self::USER_CONFIRMED;
    }

    public function isRejected(): bool
    {
        return in_array($this->confirmation_stage, [
            self::REJECTED_BY_VENDOR,
            self::REJECTED_BY_USER
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Label Accessor
    |--------------------------------------------------------------------------
    */

    public function getConfirmationStageLabelAttribute(): string
    {
        return match ($this->confirmation_stage) {

            self::LEAD_CREATED =>
                'Pending (Invited)',

            self::VENDOR_CONFIRMED =>
                'Pending (Invited by vendor)',

            self::USER_CONFIRMED =>
                'Confirmed',

            self::REJECTED_BY_VENDOR =>
                'Rejected (by vendor)',

            self::REJECTED_BY_USER =>
                'Rejected (by user)',

            default =>
                'Unknown'
        };
    }
}