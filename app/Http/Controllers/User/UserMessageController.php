<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ListingMessage;
use App\Models\ListingMessageReply;
use Illuminate\Http\Request;

use App\Models\Appointment;

class UserMessageController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $appointments = Appointment::with([
                'vendor',
                'listing',
                'messages.replies'
            ])
            ->where('inviter_id', $userId)
            ->whereHas('messages')
            ->withCount([
                'messages as unread_messages_count' => function ($q) use ($userId) {
                    $q->whereHas('replies', function ($r) use ($userId) {
                        $r->whereNull('read_at')
                          ->where('sender_id', '!=', $userId);
                    });
                }
            ])
            ->orderByDesc('start_date')
            ->get();

        return view('user.messages.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        abort_if($appointment->inviter_id !== auth()->id(), 403);

        $messages = ListingMessage::where('appointment_uid', $appointment->uid)
            ->with(['replies.sender'])
            ->get();

        // Mark vendor replies as read
        ListingMessageReply::whereNull('read_at')
            ->where('sender_id', '!=', auth()->id())
            ->whereHas('listingMessage', function ($q) use ($appointment) {
                $q->where('appointment_uid', $appointment->uid);
            })
            ->update(['read_at' => now()]);

        return view('user.messages.show', compact('appointment', 'messages'));
    }

    public function showBookingMessages($appointmentUid)
    {
        $userId = auth()->id();

        $messages = ListingMessage::with(['vendor', 'replies.sender'])
            ->where('appointment_uid', $appointmentUid)
            ->where('user_id', $userId) // security
            ->orderBy('created_at')
            ->get();

        if ($messages->isEmpty()) {
            abort(404);
        }

        // Mark vendor replies as read
        ListingMessageReply::whereHas('message', function ($q) use ($appointmentUid) {
                $q->where('appointment_uid', $appointmentUid);
            })
            ->whereNull('read_at')
            ->where('sender_id', '!=', $userId)
            ->update(['read_at' => now()]);

        return view('user.messages.show', compact('messages', 'appointmentUid'));
    }

    public function reply(Request $request, ListingMessage $listingMessage)
    {
        if ($listingMessage->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        $listingMessage->replies()->create([
            'sender_id' => auth()->id(),
            'message'   => $request->message,
        ]);

        return back()->with('success', 'Reply sent');
    }
}