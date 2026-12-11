<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingAnalytics extends Model
{
    protected $fillable = [
        'listing_id',
        'date',
        'views',
        'reviews',
        'bookmarks'
    ];
}
