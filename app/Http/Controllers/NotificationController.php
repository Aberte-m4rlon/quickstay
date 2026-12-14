<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $notifications = AppNotification::where('user_id', $user->id)
            ->latest()
            ->paginate(20);

        $layout = match ($user->role) {
            'admin', 'super_admin' => 'layouts.admin',
            'owner' => 'layouts.owner',
            default => 'layouts.renter',
        };

        return view('shared.notifications', compact('notifications', 'layout', 'user'));
    }

    public function markRead($id)
    {
        $notification = AppNotification::where('user_id', auth()->id())->findOrFail($id);
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if (request()->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        if ($notification->action_url) {
            return redirect($notification->action_url);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead()
    {
        AppNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
