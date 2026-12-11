<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ListingMessageReply extends Model
{
    use HasFactory;

    protected $table = 'listing_message_replies';

    protected $fillable = [
        'listing_message_id',
        'sender_id',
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

    // Parent Message
    public function listingMessage()
    {
        return $this->belongsTo(ListingMessage::class, 'listing_message_id');
    }

    // Sender (User or Vendor)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    // Unread replies
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    // Unread for specific user
    public function scopeUnreadForUser($query, $userId)
    {
        return $query->whereNull('read_at')
                     ->where('sender_id', '!=', $userId);
    }
}