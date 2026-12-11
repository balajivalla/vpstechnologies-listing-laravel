<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;

class ListingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'custom_service_name' => 'required|string|max:255',
        ]);

        Listing::create([
            'vendor_id' => auth()->id(),
            'category_id' => $request->category_id,
            'custom_service_name' => $request->custom_service_name,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Listing submitted. Awaiting admin approval.');
    }

    // Admin/Staff: Approve
    public function approve(Listing $listing)
    {
        $this->authorize('approve', $listing);
        $listing->update(['status' => 'approved']);

        return back()->with('success', 'Listing approved.');
    }

    // Admin/Staff: Reject
    public function reject(Listing $listing)
    {
        $this->authorize('reject', $listing);
        $listing->update(['status' => 'rejected']);

        return back()->with('success', 'Listing rejected.');
    }
}
