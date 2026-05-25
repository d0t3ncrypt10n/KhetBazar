<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * GET /api/notifications — Get all notifications for logged-in user
     */
    public function index(Request $request)
    {
        $notifications = $request->user()
            ->userNotifications()
            ->orderByDesc('created_at')
            ->paginate(20);

        if ($request->expectsJson()) {
            return response()->json($notifications);
        }

        return view('shared.notifications', compact('notifications'));
    }

    /**
     * PATCH /api/notifications/{notification}/read — Mark as read
     */
    public function markAsRead(Request $request, Notification $notification)
    {
        if ($notification->user_id !== $request->user()->id) {
            abort(403, 'You can only manage your own notifications.');
        }

        $notification->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json($notification);
        }

        return back();
    }
}
