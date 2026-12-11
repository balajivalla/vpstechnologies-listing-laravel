<?php

namespace App\Http\Controllers\Api\Public\FrontEnd;

use App\Http\Controllers\Controller; // ✅ ADD THIS
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function userAppointments(Request $request)
    {
        // $user = $request->user();

        // // Load appointments with vendor/customer info
        // $appointments = $user->appointments()
        //     ->with(['vendor:id,name', 'customer:id,name'])
        //     ->orderBy('start_date', 'desc')
        //     ->get();

        // return response()->json($appointments);

        $user = $request->user();

        // Fetch appointments where user is either the customer or the vendor
        $appointments = Appointment::with(['vendor:id,name', 'customer:id,name'])
            ->where('inviter_id', $user->id) // customer
            ->orWhere('invitee_id', $user->id) // vendor
            ->orderBy('start_date', 'desc')
            ->get();

        return response()->json([
            'auth_check' => true,
            'auth_user' => $user,
            'appointments' => $appointments,
        ]);
    }

    public function beamsShow(Appointment $appointment)
    {
        if ($appointment->inviter_id !== auth()->id()) {
            abort(403, "Unauthorized");
        }

        $appointment->load([
            'customer:id,name,email,phone',
            'vendor:id,name,email',
            'listing'
        ]);

        return response()->json($appointment);
    }

    public function show(Appointment $appointment)
    {
        /*
        |--------------------------------------------------------------------------
        | Security Check
        |--------------------------------------------------------------------------
        */

        if ($appointment->inviter_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Load Relationships
        |--------------------------------------------------------------------------
        */

        $appointment->load([
            'vendor:id,name,email',
            'customer:id,name,email'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Return Data
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'id' => $appointment->id,
            'title' => $appointment->title,
            'start_date' => $appointment->start_date,
            'end_date' => $appointment->end_date,
            'start_time' => $appointment->start_time,
            'end_time' => $appointment->end_time,
            'status' => $appointment->status,
            'confirmation_stage' => $appointment->confirmation_stage,

            'location' => $appointment->location,

            'event_address_line1' => $appointment->event_address_line1,
            'event_area' => $appointment->event_area,
            'event_city' => $appointment->event_city,
            'event_state' => $appointment->event_state,

            'vendor' => [
                'id' => $appointment->vendor->id ?? null,
                'name' => $appointment->vendor->name ?? null,
                'email' => $appointment->vendor->email ?? null,
            ],

            'customer' => [
                'id' => $appointment->customer->id ?? null,
                'name' => $appointment->customer->name ?? null,
                'email' => $appointment->customer->email ?? null,
            ]

        ]);
    }
}