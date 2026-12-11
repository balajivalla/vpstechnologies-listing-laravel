<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class StaffAppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('invitee')->latest()->paginate(20);
        return view('staff.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        return view('staff.appointments.show', compact('appointment'));
    }
}