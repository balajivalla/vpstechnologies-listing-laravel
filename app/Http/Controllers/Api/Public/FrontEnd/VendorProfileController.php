<?php

namespace App\Http\Controllers\Api\Public\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Listing;

class VendorProfileController extends Controller
{
    public function show($id)
    {
        $listing = Listing::with([
            'category',
            'vendor',
            'subcategories',
            'albums.photos',
            'portfolioImages',
        ])
        ->where('id', $id)
        ->where('status', 'approved')
        ->first();

        if (!$listing) {
            return response()->json(['message' => 'Listing not found'], 404);
        }

        // Albums
        $listing->albums->each(function ($album) {
            $album->photos->each(function ($photo) {
                if ($photo->file_path) {
                    $photo->file_path = url('storage/' . $photo->file_path);
                }
            });

            $album->cover_photo = $album->photos->first()->file_path ?? null;
        });

        // Portfolio images
        $listing->portfolioImages->each(function ($image) {
            if ($image->file_path) {
                $image->file_path = url('storage/' . $image->file_path);
            }
        });

        return response()->json($listing);
    }
}
