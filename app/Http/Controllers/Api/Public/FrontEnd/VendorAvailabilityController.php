<?php

namespace App\Http\Controllers\Api\Public\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorAvailability;
use App\Models\Appointment;
use Carbon\Carbon;

class VendorAvailabilityController extends Controller
{
    /**
     * Get single date availability
     */
    public function getAvailability(Request $request, $vendorId)
    {
        $date = $request->query('date');

        if (!$date) {
            return response()->json([
                'success' => false,
                'message' => 'Date is required'
            ], 400);
        }

        try {
            $selectedDate = Carbon::parse($date)->format('Y-m-d');

            $sessions = VendorAvailability::where('vendor_id', $vendorId)
                ->where('is_active', 1)
                ->whereDate('start_date', '<=', $selectedDate)
                ->whereDate('end_date', '>=', $selectedDate)
                ->get();

            $formattedSessions = $sessions->map(function ($session) use ($vendorId, $selectedDate) {

                // 🔥 CHECK CONFIRMED APPOINTMENTS
                $isBooked = Appointment::where('invitee_id', $vendorId)
                    ->where('start_date', $selectedDate)
                    ->where('session_type', strtolower($session->session_type))
                    ->where('status', 'Confirmed')
                    ->exists();

                return [
                    'session_type' => ucfirst($session->session_type),
                    'start_time'   => $session->start_time,
                    'end_time'     => $session->end_time,
                    'is_booked'    => $isBooked,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedSessions
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error',
                'error' => $e->getMessage()
            ], 500);
        }
}

    /**
     * Get full month availability (for calendar colors)
     */
        public function getMonthlyAvailability(Request $request, $vendorId)
{
    $year  = $request->query('year');
    $month = $request->query('month');

    if (!$year || !$month) {
        return response()->json([
            'success' => false,
            'message' => 'Year and month required'
        ], 400);
    }

    try {

        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();
        $today        = Carbon::today();

        $availabilityMap = [];

        $currentDate = $startOfMonth->copy();

        while ($currentDate->lte($endOfMonth)) {

            if ($currentDate->lt($today)) {
                $currentDate->addDay();
                continue;
            }

            $dateString = $currentDate->format('Y-m-d');

            // Count active sessions for that date
            $slotCount = VendorAvailability::where('vendor_id', $vendorId)
                ->where('is_active', 1)
                ->whereDate('start_date', '<=', $dateString)
                ->whereDate('end_date', '>=', $dateString)
                ->count();

            if ($slotCount == 0) {
                $availabilityMap[$dateString] = "fully_booked";   // 🔴 Red
            } elseif ($slotCount == 1) {
                $availabilityMap[$dateString] = "fast_filling";   // 🟡 Yellow
            } else {
                $availabilityMap[$dateString] = "available";      // 🟢 Green
            }

            $currentDate->addDay();
        }

        return response()->json([
            'success' => true,
            'data' => $availabilityMap
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Server error',
            'error' => $e->getMessage()
        ], 500);
    }
}

}