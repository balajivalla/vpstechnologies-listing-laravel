<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorOpeningHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VendorOpeningHourController extends Controller
{
    public function index()
    {
        $vendor = Auth::user();
        //dd($vendor);
        $openingHours = $vendor->openingHours()->orderBy('day_of_week')->get();
        //dd($openingHours);
        // Get today
        $today = now();

        // Fetch all intervals ordered by day of week
        $openingHours_calendar = $vendor->openingHours()
            ->orderByRaw("FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')")
            ->get()
            ->groupBy('day_of_week');

        // List of days starting from today
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $today->copy()->addDays($i);
            $days[$date->format('l')] = $date->format('d M Y');
        }
        return view('vendor.opening-hours.index', compact('openingHours','openingHours_calendar','days'));
    }

    public function store(Request $request)
    {
        $vendor = Auth::user();

        $request->validate([
            'day_of_week' => 'required|string',
            'intervals' => 'required|array',
            'intervals.*.open_time' => 'nullable|date_format:H:i',
            'intervals.*.close_time' => 'nullable|date_format:H:i',
            'intervals.*.is_closed' => 'boolean',
        ]);

        // Delete existing intervals for the day
        $vendor->openingHours()->where('day_of_week', $request->day_of_week)->delete();

        // Add new intervals
        foreach ($request->intervals as $interval) {
            $vendor->openingHours()->create([
                'day_of_week' => $request->day_of_week,
                'open_time' => $interval['open_time'] ?? null,
                'close_time' => $interval['close_time'] ?? null,
                'is_closed' => $interval['is_closed'] ?? false,
            ]);
        }

        return redirect()->back()->with('success', 'Opening hours updated successfully!');
    }

    public function destroy($id)
    {
        $hour = VendorOpeningHour::findOrFail($id);
        $hour->delete();

        return redirect()->back()->with('success', 'Interval deleted successfully!');
    }

    public function calendar()
    {
        $vendor = Auth::user();

        // Get today
        $today = now();

        // Fetch all intervals ordered by day of week
        $openingHours = $vendor->openingHours()
            ->orderByRaw("FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')")
            ->get()
            ->groupBy('day_of_week');

        // List of days starting from today
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $today->copy()->addDays($i);
            $days[$date->format('l')] = $date->format('d M Y');
        }

        return view('vendor.opening-hours.calendar', compact('openingHours', 'days'));
    }

    public function show($id)
    {
        dd('Show');
        // Optional: you can leave it empty if you don't need it
        return abort(404);
    }

    /**
     * Show FullCalendar view
     */
    public function fullCalendar()
    {
        $vendor = Auth::user();
    
        // Make sure vendor is authenticated
        if (!$vendor) {
            abort(403, 'Unauthorized');
        }
    
        // Fetch vendor opening hours
        $hours = $vendor->openingHours()->get();
    
        // Prepare events for FullCalendar
        $events = \App\Models\VendorOpeningHour::where('vendor_id', $vendor->id)
            ->get()
            ->map(function ($interval) {
                return [
                    'id' => $interval->id,
                    'title' => $interval->is_closed ? 'Closed' : 'Open',
                    'start' => "{$interval->date}T{$interval->open_time}",
                    'end'   => "{$interval->date}T{$interval->close_time}",
                    'color' => $interval->is_closed ? '#dc2626' : '#16a34a',
                ];
            });
    
        return view('vendor.opening-hours.fullcalendar', [
            'events' => $events,
            'vendor' => $vendor,
        ]);
    }

    /**
     * Create new interval
     */
    public function storeInterval(Request $request)
    {
        $vendor = Auth::user();
    
        $validator = Validator::make($request->all(), [
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i|after:open_time',
            'day_of_week' => 'required|string',
            'date' => 'required|date',
            'is_closed' => 'boolean',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ]);
        }
        /*return response()->json([
            'success' => true,
            'message' => $request->date,
            //'data' => $interval
        ]);*/
        
        $interval = VendorOpeningHour::create([
            'vendor_id' => $vendor->id,
            'day_of_week' => $request->day_of_week,
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'date' => $request->date, // ✅ fixed
            'is_closed' => $request->is_closed ?? false,
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Interval created successfully.',
            'data' => $interval
        ]);
    }

    /**
     * Update existing interval (drag/drop)
     */
    public function updateInterval(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:vendor_opening_hours,id',
            'open_time' => 'required|date_format:H:i',
            'close_time' => 'required|date_format:H:i|after:open_time',
            'day_of_week' => 'required|string',
            'date' => 'required|date',
            'is_closed' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ]);
        }

        $interval = VendorOpeningHour::find($request->id);
        $interval->update([
            'open_time' => $request->open_time,
            'close_time' => $request->close_time,
            'day_of_week' => $request->day_of_week,
            'date' => $request->date,
            'is_closed' => $request->is_closed ?? false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Interval updated successfully.',
            'data' => $interval
        ]);
    }

    /**
     * Delete interval
     */
    public function destroy_animated_calendar($id)
    {
        $interval = VendorOpeningHour::find($id);

        if (!$interval) {
            return response()->json([
                'success' => false,
                'message' => 'Interval not found.'
            ], 404);
        }

        $interval->delete();

        return response()->json([
            'success' => true,
            'message' => 'Interval deleted successfully.'
        ]);
    }

    /**
     * Helper to convert day name to index (0 = Monday)
     */
    private function getDayIndex($day)
    {
        $days = [
            'Monday' => 0,
            'Tuesday' => 1,
            'Wednesday' => 2,
            'Thursday' => 3,
            'Friday' => 4,
            'Saturday' => 5,
            'Sunday' => 6,
        ];
        return $days[$day] ?? 0;
    }
}