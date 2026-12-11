<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class AdminAppointmentController extends Controller
{
    public function show(Appointment $appointment)
    {
        $appointment->load([
            'customer:id,name,email,phone',
            'vendor:id,name,email',
            'listing:id,custom_service_name'
        ]);

        return response()->json([
            'id' => $appointment->id,
            'title' => $appointment->title,
            'start_date' => $appointment->start_date,
            'start_time' => $appointment->start_time,
            'end_time' => $appointment->end_time,
            'status' => $appointment->status,
            'customer' => $appointment->customer,
            'vendor' => $appointment->vendor,
            'listing' => $appointment->listing
        ]);
    }

    public function adminbeamsShow(Appointment $appointment)
    {
        $appointment->load([
            'customer:id,name,email,phone',
            'vendor:id,name,email',
            'listing'
        ]);

        return response()->json($appointment);
    }
}