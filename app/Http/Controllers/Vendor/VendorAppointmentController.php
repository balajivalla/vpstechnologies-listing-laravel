<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ListingMessage;

class VendorAppointmentController extends Controller
{
    public function index()
    {
        //dd("Hello");
        /* $appointments = Appointment::where('invitee_id', auth()->id())
            ->orderBy('start_date', 'desc')
            ->paginate(20); */

        $vendorId = auth()->id();
        // $appointments = Appointment::withCount('listingMessages')->first();
        // dd($appointments->toArray());

        $appointments = Appointment::with(['customer', 'listing'])
            ->where('invitee_id', $vendorId)
            ->withCount([
                'listingMessages as unread_messages_count' => function ($q) use ($vendorId) {

                    // 1️⃣ Unread initial messages
                    $q->whereNull('read_at')

                    // OR 2️⃣ Unread user replies
                    ->orWhereHas('replies', function ($r) use ($vendorId) {
                        $r->whereNull('read_at')
                        ->where('sender_id', '!=', $vendorId);
                    });
                }
            ])
            ->orderBy('start_date', 'desc')
            ->paginate(20);

        return view('vendor.appointments.index', compact('appointments'));
    }
}