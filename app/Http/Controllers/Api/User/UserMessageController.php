<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\ListingMessage;
use App\Models\ListingMessageReply;

class UserMessageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | GET USER MESSAGE LIST (for index page)
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        //dd('INSIDE USER MESSAGE INDEX');
        $userId = auth()->id();

        $appointments = Appointment::with([
                'vendor:id,name',
                'listing:id,custom_service_name',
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

        return response()->json([
            'appointments' => $appointments,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW CONVERSATION (Merged show + showBookingMessages)
    |--------------------------------------------------------------------------
    */

    public function show(Appointment $appointment)
    {
        $userId = auth()->id();

        // 🔒 Security: Only owner can view
        abort_if($appointment->inviter_id !== $userId, 403);

        $messages = ListingMessage::with([
                'replies.sender:id,name'
            ])
            ->where('appointment_uid', $appointment->uid)
            ->where('user_id', $userId)
            ->orderBy('created_at')
            ->get();

        // ✅ Mark vendor replies as read
        ListingMessageReply::whereNull('read_at')
            ->where('sender_id', '!=', $userId)
            ->whereHas('listingMessage', function ($q) use ($appointment) {
                $q->where('appointment_uid', $appointment->uid);
            })
            ->update(['read_at' => now()]);

        return response()->json([
            'messages' => $messages,
            'auth_user_id' => $userId,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | SEND REPLY
    |--------------------------------------------------------------------------
    */

    public function reply(Request $request, ListingMessage $listingMessage)
    {
        $userId = auth()->id();

        // 🔒 Security check
        if ($listingMessage->user_id !== $userId) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $reply = $listingMessage->replies()->create([
            'sender_id' => $userId,
            'message'   => $request->message,
        ]);

        return response()->json([
            'message' => 'Reply sent successfully',
            'reply'   => $reply->load('sender:id,name'),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GET TOTAL UNREAD COUNT FOR USER
    |--------------------------------------------------------------------------
    */

    public function unreadCount()
    {
        $userId = auth()->id();

        $count = ListingMessageReply::whereNull('read_at')
            ->where('sender_id', '!=', $userId)
            ->whereHas('listingMessage', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->count();

        return response()->json([
            'unread_count' => $count,
        ]);
    }
}