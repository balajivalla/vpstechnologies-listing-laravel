<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\ListingMessage;
use App\Models\ListingMessageReply;
use Illuminate\Http\Request;

use App\Models\Appointment;

class VendorMessageController extends Controller
{
    public function index()
    {
        $vendorId = auth()->id();

        $appointments = Appointment::with([
                'customer',
                'listing',
                'messages.replies'
            ])
            ->where('invitee_id', $vendorId)
            ->whereHas('messages')
            ->withCount([
                'messages as unread_messages_count' => function ($q) use ($vendorId) {

                    // initial unread message
                    $q->whereNull('read_at')

                    // OR unread user replies
                    ->orWhereHas('replies', function ($r) use ($vendorId) {
                        $r->whereNull('read_at')
                        ->where('sender_id', '!=', $vendorId);
                    });
                }
            ])
            ->orderByDesc('start_date')
            ->get();

        return view('vendor.messages.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        abort_if($appointment->invitee_id !== auth()->id(), 403);

        $messages = ListingMessage::where('appointment_uid', $appointment->uid)
            ->with(['replies.sender'])
            ->get();

        // 1️⃣ mark initial message read
        ListingMessage::where('appointment_uid', $appointment->uid)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // 2️⃣ mark user replies read
        ListingMessageReply::whereNull('read_at')
            ->where('sender_id', '!=', auth()->id())
            ->whereHas('listingMessage', function ($q) use ($appointment) {
                $q->where('appointment_uid', $appointment->uid);
            })
            ->update(['read_at' => now()]);

        return view('vendor.messages.show', compact('appointment', 'messages'));
    }

    /**
     * Show messages for a booking (vendor only)
     */
    public function showBookingMessages($appointmentUid)
    {
        $vendorId = auth()->id();

        // mark main message as read
        /* ListingMessage::where('appointment_uid', $appointmentUid)
            ->where('vendor_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]); */

        // Security: vendor can see only their bookings
        $messages = ListingMessage::with([
                'user',
                'replies.sender'
            ])
            ->where('appointment_uid', $appointmentUid)
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'asc')
            ->get();

        if ($messages->isEmpty()) {
            abort(404, 'No messages found');
        }

        // Mark user replies as read
        ListingMessageReply::whereHas('message', function ($q) use ($appointmentUid) {
                $q->where('appointment_uid', $appointmentUid);
            })
            ->whereNull('read_at')
            ->where('sender_id', '!=', $vendorId)
            ->update(['read_at' => now()]);

        return view('vendor.messages.show', compact('messages', 'appointmentUid'));
    }

    /**
     * Vendor reply
     */
    public function reply(Request $request, ListingMessage $listingMessage)
    {
        // Only vendor can reply
        if ($listingMessage->vendor_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        $listingMessage->replies()->create([
            'sender_id' => auth()->id(), // vendor
            'message'   => $request->message,
        ]);

        return back()->with('success', 'Reply sent');
    }
}