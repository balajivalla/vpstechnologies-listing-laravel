<?php

namespace App\Http\Controllers\Vendor;

use App\Models\VendorAvailability;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Carbon\Carbon;

class VendorAvailabilityController extends Controller
{
    // Vendor sees their availability
    public function index()
    {
        $vendorId = auth()->id();

        $availabilities = VendorAvailability::where('vendor_id', $vendorId)->get();

        $availabilitiesByDate = [];

        foreach ($availabilities as $slot) {
            $start = Carbon::parse($slot->start_date);
            $end   = Carbon::parse($slot->end_date);

            while ($start->lte($end)) {
                $dateKey = $start->format('Y-m-d');

                $availabilitiesByDate[$dateKey][] = [
                    'start_time' => $slot->start_time,
                    'end_time'   => $slot->end_time,
                    'is_active'  => $slot->is_active,
                ];

                $start->addDay();
            }
        }
        return view('vendor.availabilities.index', compact('availabilities', 'availabilitiesByDate'));
    }

    // Store new availability slot
    public function store(Request $request)
    {
        $request->validate([
            'date_range' => ['required', 'string'], // comma-separated dates
            'session_type' => 'required|in:morning,evening',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        $vendorId = auth()->id();

        // Split the dates, trim spaces, remove empty strings
        $dates = collect(explode(',', $request->date_range))
            ->map(fn($d) => trim($d))
            ->filter()
            ->toArray();

        if (empty($dates)) {
            return back()->withErrors(['date_range' => 'Please select at least one date'])->withInput();
        }

        $overlappingDates = [];
        $savedDates = [];
        $invalidDates = [];

        foreach ($dates as $date) {

            $date = trim($date);

            // Validate date format
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $invalidDates[] = $date;
                continue;
            }

            $startDate = Carbon::parse($date);
            $endDate   = Carbon::parse($date); // ✅ same day now

            // ✅ Session-based time logic
            if ($request->session_type === 'morning') {
                $startTime = '06:00';
                $endTime   = '18:00';
            } elseif ($request->session_type === 'evening') {
                $startTime = '18:00';
                $endTime   = '23:59'; // 🔥 FIXED
            } else {
                $invalidDates[] = $date;
                continue;
            }

            // Overlap check
            if ($this->hasOverlap(
                $vendorId,
                $startDate->toDateString(),
                $endDate->toDateString(),
                $startTime,
                $endTime
            )) {
                $overlappingDates[] = $date;
                continue;
            }

            //dd($request->session_type);

            VendorAvailability::create([
                'vendor_id'    => $vendorId,
                'start_date'   => $startDate->toDateString(),
                'end_date'     => $endDate->toDateString(),
                'start_time'   => $startTime,
                'end_time'     => $endTime,
                'session_type' => $request->session_type,
                'is_active'    => true,
            ]);

            $savedDates[] = $date;
        }

        // Prepare message
        //$messages = [];
        /* $messagesAvaadded = "";
        $messagesO = "";
        $messagesI = "";
        if (!empty($savedDates)) {
            $messagesAvaadded = "Availability added for: " . implode(', ', $savedDates);
        }

        if (!empty($overlappingDates) && !empty($invalidDates)) {
            $messagesO = "Could not add availability for overlapping dates: " . implode(', ', $overlappingDates) . "\nInvalid dates: " . implode(', ', $invalidDates);
            return back()->with('success', !empty($savedDates) ? $messagesAvaadded : null)->withErrors(['availability' => $messagesO])->withInput();
        }
        
        if (!empty($overlappingDates)) {
            $messagesO = "Could not add availability for overlapping dates: " . implode(', ', $overlappingDates);
            return back()->with('success', !empty($savedDates) ? $messagesAvaadded : null)->withErrors(['availability' => $messagesO])->withInput();
        }

        if (!empty($invalidDates)) {
            $messagesI = "Invalid dates: " . implode(', ', $invalidDates);
            return back()->with('success', !empty($savedDates) ? $messagesAvaadded : null)->withErrors(['date_range' => $messagesI])->withInput();
        }

        return back()->with('success', $messagesAvaadded); */

        $successMsg = '';
        $errorMsgs  = [];

        if (!empty($savedDates)) {
            $successMsg = "Availability added for: " . implode(', ', $savedDates);
        }

        if (!empty($overlappingDates)) {
            $errorMsgs['availability'] =
                "Could not add availability for overlapping dates: " .
                implode(', ', $overlappingDates);
        }

        if (!empty($invalidDates)) {
            $errorMsgs['date_range'] =
                "Invalid dates: " . implode(', ', $invalidDates);
        }

        // ✅ Return response
        if (!empty($errorMsgs)) {
            return back()
                ->with('success', $successMsg ?: null)
                ->withErrors($errorMsgs)
                ->withInput();
        }

        return back()->with('success', $successMsg);

    }

    public function edit(VendorAvailability $availability)
    {
        $this->authorize('update', $availability);
        return view('vendor.availabilities.edit', compact('availability'));
    }

    public function update(Request $request, VendorAvailability $availability)
    {
        $this->authorize('update', $availability);

        // ✅ Validation for single date
        $request->validate([
            'date_range' => ['required', 'string', 'regex:/^\d{4}-\d{2}-\d{2}$/'], // single date format
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        $vendorId = auth()->id();
        $date = $request->date_range;

        // Validate date format
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return back()->withErrors(['date_range' => "Invalid date format: {$date}"])->withInput();
        }

        // Check for overlap (ignore current availability)
        if ($this->hasOverlap($vendorId, $date, $date, $request->start_time, $request->end_time, $availability->id)) {
            return back()->withErrors(['availability' => "The entered availability overlaps with an existing one."])->withInput();
        }

        // Update availability
        $availability->update([
            'start_date' => $date,
            'end_date'   => $date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
        ]);

        return back()->with('success', "Availability updated for: {$date}");
    }

    // Delete slot
    public function destroy(VendorAvailability $availability)
    {
        $this->authorize('delete', $availability);
        $availability->delete();

        //return back()->with('success', 'Availability deleted.');
        return back()->withErrors(['availability' => 'Availability deleted.'])->withInput();
    }

    public function show()
    {
        $vendorId = auth()->id();

        // Fetch all slots of this vendor
        $availabilities = VendorAvailability::where('vendor_id', $vendorId)->get();

        // Group by date
        $grouped = $availabilities
                    //->sortBy('start_date') // ✅ sort by date first
                    ->groupBy('start_date')
                    ->map(function ($items) {
                        return $items
                            ->sortBy(function ($item) {
                                // ✅ Convert start_time to timestamp for accurate sorting
                                return strtotime($item->start_time);
                            })
                            ->map(function ($item) {
                                return [
                                    'id'         => $item->id,
                                    'start_time' => $item->start_time,
                                    'end_time'   => $item->end_time,
                                    'is_active'  => $item->is_active,
                                ];
                            })
                            ->values(); // ✅ reset array keys
                    });

        return view('vendor.availabilities.show', [
            'availabilitiesByDate' => $grouped,
        ]);
    }

    private function validateAndParse(Request $request)
    {
        $request->validate([
            'date_range' => ['required', 'string', 'regex:/^\d{4}-\d{2}-\d{2}\s+to\s+\d{4}-\d{2}-\d{2}$/'],
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ]);

        [$startDate, $endDate] = explode(' to ', $request->date_range);

        if ($startDate > $endDate) {
            back()->withErrors(['date_range' => 'Start date cannot be after end date'])->throwResponse();
        }

        return [$startDate, $endDate];
    }

    private function hasOverlap(
        $vendorId,
        $startDate,
        $endDate,
        $startTime,
        $endTime,
        $ignoreId = null
    ) {
        $newStart = Carbon::parse("{$startDate} {$startTime}");
        $newEnd   = Carbon::parse("{$endDate} {$endTime}");

        return VendorAvailability::where('vendor_id', $vendorId)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->get()
            ->contains(function ($slot) use ($newStart, $newEnd) {

                $existingStart = Carbon::parse(
                    "{$slot->start_date} {$slot->start_time}"
                );

                $existingEnd = Carbon::parse(
                    "{$slot->end_date} {$slot->end_time}"
                );

                // ✅ Standard overlap check
                return $newStart < $existingEnd && $newEnd > $existingStart;
            });
    }
    
    /*private function hasOverlap($vendorId, $startDate, $endDate, $startTime, $endTime, $ignoreId = null)
    {
        return VendorAvailability::where('vendor_id', $vendorId)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function ($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                      ->orWhereBetween('end_time', [$startTime, $endTime])
                      ->orWhere(function ($q) use ($startTime, $endTime) {
                          $q->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                      });
            })
            ->exists();
    }*/
}