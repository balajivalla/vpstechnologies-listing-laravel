<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reviews extends Model
{
	use SoftDeletes;
	
    protected $fillable = [
        'user_id',
        'vendor_id',
        'listing_id',
        'rating',
        'review',
        'is_approved'
    ];

    public function user()
	{
	    return $this->belongsTo(\App\Models\User::class);
	}


    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    // public static function siteAverageRating(): float
    // {
    //     return round(
    //         self::where('is_approved', 1)
    //             ->whereNull('deleted_at')
    //             ->avg('rating') ?? 0,
    //         1
    //     );
    // }

    // public static function siteReviewsCount(): int
    // {
    //     return self::where('is_approved', 1)
    //         ->whereNull('deleted_at')
    //         ->count();
    // }

    /* --------------------------------
     | Homepage Stats (Show All Reviews)
     |--------------------------------*/

    public static function siteAverageRating(): float
    {
        return round(
            self::whereNull('deleted_at')
                ->avg('rating') ?? 0,
            1
        );
    }

    public static function siteReviewsCount(): int
    {
        return self::whereNull('deleted_at')->count();
    }



    // For Reviews
    public static function listingAverageRating($listingId): float
    {
        return round(
            self::where('listing_id', $listingId)
                ->where('is_approved', 1)
                ->whereNull('deleted_at')
                ->avg('rating') ?? 0,
            1
        );
    }

    public static function listingReviewsCount($listingId): int
    {
        return self::where('listing_id', $listingId)
            ->where('is_approved', 1)
            ->whereNull('deleted_at')
            ->count();
    }
}