<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Reviews;

class UserReviewController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'listing_id' => 'required|exists:listings,id',
            'vendor_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
        ]);

        $review = Reviews::where('user_id', auth()->id())
            ->where('listing_id', $request->listing_id)
            ->whereNull('deleted_at')
            ->first();

        if ($review && $review->is_approved) {
            return response()->json([
                'message' => 'You already reviewed this listing.'
            ], 400);
        }

        if ($review) {

            $review->update([
                'rating' => $request->rating,
                'review' => $request->review,
            ]);

            return response()->json([
                'message' => 'Review updated and pending approval.'
            ]);
        }

        Reviews::create([
            'user_id' => auth()->id(),
            'vendor_id' => $request->vendor_id,
            'listing_id' => $request->listing_id,
            'rating' => $request->rating,
            'review' => $request->review,
            'is_approved' => false,
        ]);

        return response()->json([
            'message' => 'Review submitted for approval.'
        ]);
    }

    public function listingReviewStats($listingId)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'average_rating' => Reviews::listingAverageRating($listingId),
                'reviews_count' => Reviews::listingReviewsCount($listingId),
            ]
        ]);
    }

    // public function userReviewedListings()
    // {
    //     $reviews = Reviews::where('user_id', auth()->id())
    //         ->whereNull('deleted_at')
    //         ->pluck('listing_id');

    //     return response()->json([
    //         'success' => true,
    //         'data' => $reviews
    //     ]);
    // }

}