<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    /**
     * Show listing detail
     */
    // public function show(Listing $listing)
    // {
    //     if ($listing->status !== 'approved') {
    //         return response()->json([
    //             'message' => 'Listing not found'
    //         ], 404);
    //     }

    //     $listing->load([
    //         'vendor:id,name,slug',
    //         'category:id,name,slug',
    //         'location:id,name,slug',
    //         'albums.photos',
    //         'reviews.user:id,name',
    //         'availabilities',
    //     ]);

    //     return response()->json($listing);
    // }

    public function show(Listing $listing)
    {
        if ($listing->status !== 'approved') {
            return response()->json([
                'message' => 'Listing not found'
            ], 404);
        }

        $listing->load([
            'vendor:id,name,slug',
            'category:id,name,slug',
            'location:id,name,slug',
            'albums.photos',
            'reviews.user:id,name',
            'availabilities',
        ]);

        return response()->json($listing);
    }

    /**
     * Album grid
     */
    public function albums(Listing $listing)
    {
        abort_if($listing->status !== 'approved', 404);

        return response()->json([
            'albums' => $listing->albums()->withCount('photos')->get()
        ]);
    }

    /**
     * Single album slideshow
     */
    public function albumShow(Listing $listing, $albumId)
    {
        abort_if($listing->status !== 'approved', 404);

        $album = $listing->albums()
            ->with('photos')
            ->findOrFail($albumId);

        return response()->json([
            'album' => $album
        ]);
    }
}