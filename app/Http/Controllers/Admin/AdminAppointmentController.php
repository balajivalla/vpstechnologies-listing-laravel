<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

use App\Models\Notification;

class AdminAppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('invitee')->paginate(20);

        return view('admin.appointments.index', compact('appointments'));
    }

    // Roopesh Krishna 30-Dec-2025 start

    public function show(Appointment $appointment)
    {
        Notification::where('appointment_id', $appointment->id)
        ->where('receiver_id', auth()->id())
        ->where('is_read', false)
        ->update([
            'is_read' => true,
            // 'read_at' => now(),
        ]);
        return view('admin.appointments.show', compact('appointment'));
    }
     // Roopesh Krishna 30-Dec-2025 end
}

/* namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('invitee')->latest()->paginate(20);
        return view('admin.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        return view('admin.appointments.show', compact('appointment'));
    }
} */