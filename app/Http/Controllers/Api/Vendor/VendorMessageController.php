<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\ListingMessage;
use App\Models\ListingMessageReply;

class VendorMessageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GET ALL CONVERSATIONS (Vendor Inbox)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $vendorId = auth()->id();

        $appointments = Appointment::with([
                'customer:id,name',
                'listing:id,custom_service_name',
            ])
            ->where('invitee_id', $vendorId)
            ->whereHas('messages')
            ->withCount([
                'messages as unread_messages_count' => function ($q) use ($vendorId) {

                    // unread main message
                    $q->whereNull('read_at')

                    // OR unread replies from customer
                    ->orWhereHas('replies', function ($r) use ($vendorId) {
                        $r->whereNull('read_at')
                          ->where('sender_id', '!=', $vendorId);
                    });
                }
            ])
            ->orderByDesc('start_date')
            ->get();

        return response()->json([
            'success' => true,
            'appointments' => $appointments
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET SINGLE BOOKING MESSAGES
    |--------------------------------------------------------------------------
    */
    public function showByAppointment($appointmentUid)
    {
        $vendorId = auth()->id();

        // Security check
        $appointment = Appointment::where('uid', $appointmentUid)
            ->where('invitee_id', $vendorId)
            ->firstOrFail();

        $messages = ListingMessage::with([
                'user:id,name,email,phone',
                'replies.sender:id,name'
            ])
            ->where('appointment_uid', $appointmentUid)
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'asc')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | MARK MAIN MESSAGES AS READ
        |--------------------------------------------------------------------------
        */
        ListingMessage::where('appointment_uid', $appointmentUid)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        /*
        |--------------------------------------------------------------------------
        | MARK REPLIES AS READ (ONLY CUSTOMER REPLIES)
        |--------------------------------------------------------------------------
        */
        ListingMessageReply::whereHas('listingMessage', function ($q) use ($appointmentUid) {
                $q->where('appointment_uid', $appointmentUid);
            })
            ->whereNull('read_at')
            ->where('sender_id', '!=', $vendorId)
            ->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'appointment' => $appointment,
            'messages' => $messages
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SEND REPLY
    |--------------------------------------------------------------------------
    */
    public function reply(Request $request, ListingMessage $listingMessage)
    {
        $vendorId = auth()->id();

        // Security check
        if ($listingMessage->vendor_id !== $vendorId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $reply = $listingMessage->replies()->create([
            'sender_id' => $vendorId,
            'message'   => $request->message,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply sent successfully',
            'reply'   => $reply->load('sender:id,name')
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET TOTAL UNREAD COUNT (Optional but Useful)
    |--------------------------------------------------------------------------
    */
    public function unreadCount()
    {
        $vendorId = auth()->id();

        $count = ListingMessage::where('vendor_id', $vendorId)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count
        ]);
    }
}