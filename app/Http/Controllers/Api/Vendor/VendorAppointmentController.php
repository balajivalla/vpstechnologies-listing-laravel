<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Listing;

use App\Models\Appointment;

class VendorAppointmentController extends Controller
{
    public function vendorbeamsShow(Appointment $appointment)
    {
        if ($appointment->invitee_id !== auth()->id()) {
            abort(403, "Unauthorized");
        }

        $appointment->load([
            'customer:id,name,email,phone',
            'listing'
        ]);

        return response()->json($appointment);
    }
}


