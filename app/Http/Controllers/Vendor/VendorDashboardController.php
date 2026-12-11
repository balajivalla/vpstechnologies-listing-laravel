<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingDailyAnalytics;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class VendorDashboardController extends Controller
{

	public function index()
    {
        $vendorId = auth()->id();

        // REAL DATA (from existing table)
        $activeListings = Listing::where('vendor_id', $vendorId)
            ->where('status', 'approved')
            ->count();

        $totalViews = ListingDailyAnalytics::whereIn(
            'listing_id',
            Listing::where('vendor_id', $vendorId)->pluck('id')
        )->sum('views');

        $totalReviews = ListingDailyAnalytics::whereIn(
            'listing_id',
            Listing::where('vendor_id', $vendorId)->pluck('id')
        )->sum('reviews');

        $bookmarked = ListingDailyAnalytics::whereIn(
            'listing_id',
            Listing::where('vendor_id', $vendorId)->pluck('id')
        )->sum('bookmarks');

        // Recent activities (real)
        $recentListings = Listing::where('vendor_id', $vendorId)
            ->latest('updated_at')
            ->take(7)
            ->get();

        $startDate = Carbon::today()->subDays(6);
        $endDate   = Carbon::today();

        $days = collect(
            \Carbon\CarbonPeriod::create($startDate, $endDate)
        );

        $labels = $days->map(fn ($d) => $d->format('M d'));

        $viewsByDate = ListingDailyAnalytics::whereBetween('date', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d')
            ])
            ->whereIn(
                'listing_id',
                Listing::where('vendor_id', $vendorId)->pluck('id')
            )
            ->selectRaw('date, SUM(views) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $chartValues = $days->map(fn ($day) =>
            $viewsByDate[$day->format('Y-m-d')] ?? 0
        );

        // Balaji 24-Dec-2025 Start
        /* $confirmedBookings = Appointment::with('customer')
                        ->where('invitee_id', auth()->id())
                        ->where('status', 'confirmed')
                        ->get()
                        ->groupBy(function ($booking) {
                            return \Carbon\Carbon::parse($booking->start_date)->format('Y-m-d');
                        }); */
        $confirmedBookings = Appointment::with('customer')
                            ->where('invitee_id', auth()->id())
                            ->where('status', 'confirmed')
                            ->get();
        // Balaji 24-Dec-2025 End

        return view('dashboards.vendor', compact(
            'activeListings',
            'totalViews',
            'totalReviews',
            'bookmarked',
            'recentListings',
            'labels',
            'chartValues',
            'startDate',
            'endDate',
            'confirmedBookings'
        ));
    }

}