<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingDailyAnalytics;
use App\Models\Appointment;
use Carbon\Carbon;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $vendorId = auth()->id();

        $listingIds = Listing::where('vendor_id', $vendorId)->pluck('id');

        $activeListings = Listing::where('vendor_id', $vendorId)
            ->where('status', 'approved')
            ->count();

        $totalViews = ListingDailyAnalytics::whereIn('listing_id', $listingIds)
            ->sum('views');

        $totalReviews = ListingDailyAnalytics::whereIn('listing_id', $listingIds)
            ->sum('reviews');

        $bookmarked = ListingDailyAnalytics::whereIn('listing_id', $listingIds)
            ->sum('bookmarks');

        /* ================= NEW DYNAMIC STATS ================= */

        // Total Leads (appointments created)
        $totalLeads = Appointment::where('invitee_id', $vendorId)->count();

        // Times Booked (only confirmed bookings)
        $timesBooked = Appointment::where('invitee_id', $vendorId)
            ->where('status', 'confirmed')
            ->count();

        /* ===================================================== */


        $recentListings = Listing::where('vendor_id', $vendorId)
            ->latest('updated_at')
            ->take(7)
            ->get();

        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today();

        $days = collect(
            \Carbon\CarbonPeriod::create($startDate, $endDate)
        );

        $labels = $days->map(fn ($d) => $d->format('M d'));

        $viewsByDate = ListingDailyAnalytics::whereBetween('date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d')
            ])
            ->whereIn('listing_id', $listingIds)
            ->selectRaw('date, SUM(views) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $chartValues = $days->map(fn ($day) =>
            $viewsByDate[$day->format('Y-m-d')] ?? 0
        );

        $confirmedBookings = Appointment::with('customer')
            ->where('invitee_id', $vendorId)
            ->where('status', 'confirmed')
            ->get();

        return response()->json([
            'stats' => [
                'activeListings' => $activeListings,
                'totalViews' => $totalViews,
                'totalReviews' => $totalReviews,
                'bookmarked' => $bookmarked,
                'totalLeads' => $totalLeads,
                'timesBooked' => $timesBooked
            ],
            'recentListings' => $recentListings,
            'chart' => [
                'labels' => $labels,
                'values' => $chartValues
            ],
            'bookings' => $confirmedBookings
        ]);
    }
}