<?php

namespace App\Http\Controllers\Api\Public\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Listing::with(['category', 'subcategories', 'albums'])
            ->withAvg(['reviews as average_rating' => function ($q) {
                $q->where('is_approved', 1)->whereNull('deleted_at');
            }], 'rating')
            ->withCount(['reviews as reviews_count' => function ($q) {
                $q->where('is_approved', 1)->whereNull('deleted_at');
            }]);

        if ($request->filled('search')) {
            $query->where('custom_service_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $allowedSorts = ['created_at', 'custom_service_name', 'status'];
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        $listings = $query->orderBy($sortBy, $sortDir)->get();

        $listings->transform(function ($listing) {

            $listing->youtube_links = json_decode($listing->youtube_links, true) ?? [];

            if ($listing->featured_image) {
                $listing->featured_image = url('storage/' . $listing->featured_image);
            }

            return $listing;
        });

        return response()->json($listings);
    }

   
    // Based on all reviews
//     public function siteRating()
// {
//     $average = Reviews::where('is_approved', 1)
//         ->whereNull('deleted_at')
//         ->avg('rating');

//     $count = Reviews::where('is_approved', 1)
//         ->whereNull('deleted_at')
//         ->count();

//     return response()->json([
//         'average_rating' => round($average ?? 0, 1),
//         'reviews_count' => $count
//     ]);
// }
}