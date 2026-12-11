<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\User;
use App\Models\Notification;

class ListingApprovalController extends Controller
{
    public function index()
    {
        $listings = Listing::with('vendor', 'category')
            ->latest()
            ->get();

        return response()->json([
            'listings' => $listings->makeHidden([])->append([])
        ]);

        return response()->json($listings);
    }

    public function approve(Listing $listing)
    {
        $listing->update(['status' => 'approved']);

        $vendor = User::find($listing->vendor_id);

        Notification::create([
            'listing_id'  => $listing->id,
            'receiver_id' => $vendor->id,
            'creator_id'  => auth()->id(),
            'type'        => 'approved',
            'is_read'     => false,
        ]);

        return response()->json([
            'message' => 'Listing approved successfully.',
            'data' => $listing
        ]);
    }

    public function reject(Listing $listing)
    {
        $listing->update(['status' => 'rejected']);

        $vendor = User::find($listing->vendor_id);

        Notification::create([
            'listing_id'  => $listing->id,
            'receiver_id' => $vendor->id,
            'creator_id'  => auth()->id(),
            'type'        => 'rejected',
            'is_read'     => false,
        ]);

        return response()->json([
            'message' => 'Listing rejected successfully.',
            'data' => $listing
        ]);
    }

    public function verifyLocation(Listing $listing)
    {
        $user = auth()->user();

        $listing->location_verified_by =
            $user->hasRole('super-admin') ? 'super-admin'
            : ($user->hasRole('admin') ? 'admin' : 'staff');

        $listing->location_verified_by_user_id = $user->id;

        $listing->save();

        return response()->json([
            'message' => 'Location verified successfully.',
            'data' => $listing
        ]);
    }

    public function show(Listing $listing)
    {
        $this->authorize('view', $listing); // optional but recommended

        $listing->load([
            'vendor',
            'category',
            'subcategories',
            'albums.photos',
            'portfolioImages'
        ]);

        // Decode YouTube links if stored as JSON
        $listing->youtube_links = json_decode($listing->youtube_links, true) ?? [];

        return response()->json([
            'data' => $listing
        ]);
    }
}