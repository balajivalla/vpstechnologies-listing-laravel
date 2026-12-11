<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\VendorAvailability;

class AvailabilityController extends Controller
{
    public function index()
    {
        $availabilities = VendorAvailability::with('vendor:id,name')
            ->orderBy('start_date')
            ->orderBy('start_time')
            ->get();

        // Group by vendor → then by date
        $vendorCalendars = $availabilities->groupBy('vendor.name')->map(function ($vendorSlots) {
            return $vendorSlots->groupBy('start_date')->map(function ($daySlots) {
                return $daySlots
                    ->sortBy(fn($s) => strtotime($s->start_time))
                    ->map(fn($s) => [
                        'id'         => $s->id,
                        'start_time' => $s->start_time,
                        'end_time'   => $s->end_time,
                        'is_active'  => $s->is_active,
                    ])->values();
            });
        });

        return view('staff.availabilities.index', compact('vendorCalendars'));
    }
}