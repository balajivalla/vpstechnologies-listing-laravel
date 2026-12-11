<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingDailyAnalytics extends Model
{
    protected $table = 'listing_analytics';

    protected $fillable = [
        'listing_id',
        'date',
        'views',
        'reviews',
        'bookmarks'
    ];
}
