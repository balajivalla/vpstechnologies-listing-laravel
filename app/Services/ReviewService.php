<?php

namespace App\Services;

use App\Models\Reviews;
use App\Models\ListingDailyAnalytics;
use Carbon\Carbon;

class ReviewService
{
    public static function updateListingReviewCount(int $listingId): void
    {
        $today = Carbon::today()->toDateString();

        $approvedReviewsCount = Reviews::where('listing_id', $listingId)
            ->where('is_approved', 1)
            ->whereNull('deleted_at')
            ->count();

        ListingDailyAnalytics::updateOrCreate(
            [
                'listing_id' => $listingId,
                'date' => $today,
            ],
            [
                'reviews' => $approvedReviewsCount,
            ]
        );
    }
}
