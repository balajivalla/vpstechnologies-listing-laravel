<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reviews;
use App\Services\ReviewService;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Reviews::with(['user', 'vendor', 'listing'])
            ->latest()
            ->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve($id)
	{
	    $review = Reviews::findOrFail($id);
	    $review->update(['is_approved' => 1]);

	    ReviewService::updateListingReviewCount($review->listing_id);

	    return back()->with('success', 'Review approved successfully');
	}


    public function reject($id)
	{
	    $review = Reviews::findOrFail($id);
	    $listingId = $review->listing_id;

	    $review->delete(); // soft delete

	    ReviewService::updateListingReviewCount($review->listing_id);

	    return back()->with('success', 'Review rejected successfully');
	}

}
