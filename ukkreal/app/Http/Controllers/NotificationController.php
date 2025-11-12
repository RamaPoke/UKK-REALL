<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display notifications page
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark single notification as read
     */
    public function markAsRead(Notification $notification)
    {
        // Pastikan notifikasi milik user yang login
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        // Redirect ke related item jika ada
        if ($notification->related_type === 'pengaduan' && $notification->related_id) {
            return redirect()->route('pengguna.pengaduan.show', $notification->related_id);
        }

        return redirect()->back();
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        NotificationService::markAllAsRead(Auth::id());

        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    /**
     * Get unread count (for AJAX)
     */
    public function getUnreadCount()
    {
        $count = NotificationService::getUnreadCount(Auth::id());

        return response()->json(['count' => $count]);
    }

    /**
     * Get recent notifications (for dropdown)
     */
    public function getRecent()
    {
        $notifications = NotificationService::getRecent(Auth::id(), 5);

        return response()->json(['notifications' => $notifications]);
    }
}
