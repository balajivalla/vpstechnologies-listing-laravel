<?php

namespace App\Models;

use mindtwo\Appointable\Contracts\Invitee;
use mindtwo\Appointable\Concerns\BaseInvitee;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Spatie\Permission\Traits\HasRoles;

use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable implements Invitee
{
    use HasRoles;
    use BaseInvitee;        // REQUIRED for Invitee to work
    use HasFactory, Notifiable;
    use HasApiTokens;

    protected $fillable = [
        'google_id',
        'name',
        'email',
        'password',
        'phone',
        'website',
        'facebook',
        'twitter',
        'youtube',
        'instagram',
        'whatsapp',
        'skypeid',
        'is_email_verified',
        'is_phone_verified',
        'email_verified_at',
        'phone_verified_at',
        'profile_image',
        'address_line1',
        'address_line2',
        'area',
        'city',
        'state',
        'landmark',
        'languages', // Roopesh Krishna  29-nov-2025
        'minimum_response_time',  // Roopesh Krishna 02-Dec-2025
        'maximum_response_time',  // Roopesh Krishna 02-Dec-2025
        'aadhar',
        'is_aadhar_verified',
        'aadhar_verified_at',
        'aadhar_verified_by',
        'aadhar_verified_user_id',
        'is_aadhar_rejected',
        'aadhar_rejection_reason',
        'aadhar_rejected_at',
        'aadhar_rejected_by_user_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'aadhar_verified_at' => 'datetime',
        'aadhar_rejected_at' => 'datetime',
    ];

    // Vendor's appointments
    public function appointments()
    {
        return $this->hasMany(\App\Models\Appointment::class, 'invitee_id');
    }

    // Invitee contract methods
    public function getInviteeName(): string
    {
        return $this->name;
    }

    public function getInviteeEmail(): string
    {
        return $this->email;
    }

    public function getInviteePhone(): ?string
    {
        return $this->phone ?? null;
    }

    public function openingHours()
    {
        return $this->hasMany(VendorOpeningHour::class, 'vendor_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // A vendor can have many availability slots
    public function availabilities(): HasMany
    {
        return $this->hasMany(VendorAvailability::class, 'vendor_id');
    }
}