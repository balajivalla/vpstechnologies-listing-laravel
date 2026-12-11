<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\ListingDailyAnalytics;
use Carbon\CarbonPeriod;

class VendorStatisticsController extends Controller
{

    public function listings()
    {
        $listings = Listing::where('vendor_id',auth()->id())
            ->select('id','custom_service_name')
            ->orderBy('custom_service_name')
            ->get();

        return response()->json([
            'listings'=>$listings
        ]);
    }


    public function index(Request $request)
    {
        $vendorId = auth()->id();

        $listingId = $request->listing_id ?? 'all';
        $metric = $request->metric ?? 'views';
        $startDate = $request->start_date ?? now()->subDays(6)->format('Y-m-d');
        $endDate = $request->end_date ?? now()->format('Y-m-d');

        $column = match ($metric) {
            'reviews' => 'reviews',
            'bookmarks' => 'bookmarks',
            default => 'views',
        };

        $days = collect(CarbonPeriod::create($startDate,$endDate));

        $listingIds = $listingId === 'all'
            ? Listing::where('vendor_id',$vendorId)->pluck('id')
            : [$listingId];

        $query = ListingDailyAnalytics::whereBetween('date',[$startDate,$endDate])
            ->whereIn('listing_id',$listingIds)
            ->selectRaw("date, SUM($column) as total")
            ->groupBy('date')
            ->pluck('total','date');

        return response()->json([
            'labels'=>$days->map(fn($d)=>$d->format('M d'))->values(),
            'data'=>$days->map(fn($d)=>$query[$d->format('Y-m-d')] ?? 0)->values()
        ]);
    }

}