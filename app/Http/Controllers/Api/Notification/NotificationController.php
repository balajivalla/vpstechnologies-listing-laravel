<?php

namespace App\Http\Controllers\Api\Notification;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // 🔔 Get Notifications (with Listing Service Name)
    public function index(Request $request)
    {
        // $notifications = Notification::where('receiver_id', $request->user()->id)
        //     ->with('listing')
        //     ->orderBy('created_at', 'desc')
        //     ->limit(20)
        //     ->get();

        // return response()->json($notifications);

        $notifications = Notification::where('receiver_id', $request->user()->id)
            ->with([
                'listing',
                'creator:id,name',
                'appointment.linkable'
            ])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json($notifications);
    }

    public function unreadCounts(Request $request)
    {
        $count = Notification::where('receiver_id', $request->user()->id)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'unread_count' => $count
        ]);
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('receiver_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'message' => 'Notification marked as read'
        ]);
    }
}