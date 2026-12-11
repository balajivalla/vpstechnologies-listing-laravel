<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use App\Models\Listing;
use App\Models\ListingDailyAnalytics;
use Carbon\CarbonPeriod;

class ListingAnalytics extends Component
{
    public $listings = [];
    public $listingId = 'all';
    public $metric = 'views';
    public $startDate;
    public $endDate;

    public function mount()
    {
        $this->startDate = now()->subDays(6)->format('Y-m-d');
        $this->endDate   = now()->format('Y-m-d');

        $this->listings = Listing::where('vendor_id', auth()->id())
            ->select('id', 'custom_service_name')
            ->orderBy('custom_service_name')
            ->get();
    }

    /** Computed property (v3 way) */
    public function getChartProperty()
    {
        $days = collect(CarbonPeriod::create($this->startDate, $this->endDate));

        $column = match ($this->metric) {
            'reviews'   => 'reviews',
            'bookmarks' => 'bookmarks',
            default     => 'views',
        };

        $query = ListingDailyAnalytics::whereBetween('date', [
                $this->startDate,
                $this->endDate
            ])
            ->whereIn(
                'listing_id',
                $this->listingId === 'all'
                    ? Listing::where('vendor_id', auth()->id())->pluck('id')
                    : [$this->listingId]
            )
            ->selectRaw("date, SUM($column) as total")
            ->groupBy('date')
            ->pluck('total', 'date');

        return [
            'labels' => $days->map(fn ($d) => $d->format('M d'))->values(),
            'data'   => $days->map(fn ($d) =>
                $query[$d->format('Y-m-d')] ?? 0
            )->values(),
        ];
    }

    public function render()
    {
        return view('livewire.vendor.listing-analytics');
    }
}
