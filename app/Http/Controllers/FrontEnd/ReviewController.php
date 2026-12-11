<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reviews;

class ReviewController extends Controller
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
            return back()->with('error', 'You already reviewed this listing.');
        }

        if ($review) {
            $review->update([
                'rating' => $request->rating,
                'review' => $request->review,
            ]);

            return back()->with('success', 'Review updated and pending approval.');
        }

        Reviews::create([
            'user_id' => auth()->id(),
            'vendor_id' => $request->vendor_id,
            'listing_id' => $request->listing_id,
            'rating' => $request->rating,
            'review' => $request->review,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Review submitted for approval.');
    }

    public function destroy(Reviews $review)
    {
        abort_if(
            $review->user_id !== auth()->id() || $review->is_approved,
            403
        );

        $review->delete();

        return back()->with('success', 'Review deleted.');
    }


}
