<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ListingMessage extends Model
{
    use HasFactory;

    protected $table = 'listing_messages';

    protected $fillable = [
        'listing_id',
        'appointment_uid',
        'vendor_id',
        'user_id',
        'email',
        'phone',
        'message',
        'read_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Listing
    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    // Vendor (User model)
    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    // Customer/User who created message
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Replies to this message
    public function replies()
    {
        return $this->hasMany(ListingMessageReply::class)
                    ->orderBy('created_at'); // important for chat order
    }

    // Related appointment (uses UID instead of ID)
    public function appointment()
    {
        return $this->belongsTo(
            Appointment::class,
            'appointment_uid',
            'uid'
        );
    }
}