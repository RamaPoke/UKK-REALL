<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Tampilkan semua notifikasi admin
     */
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Tandai notifikasi sebagai dibaca dan redirect ke halaman terkait
     */
    public function read($id)
    {
        $notification = Notification::where('id_notification', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Tandai sebagai dibaca
        $notification->markAsRead();

        // Redirect berdasarkan tipe notifikasi
        switch ($notification->type) {
            case 'new_item_validation':
                return redirect()->route('admin.pending-validations')
                    ->with('success', 'Notifikasi dibaca');

            case 'item_approved':
            case 'item_rejected':
                return redirect()->route('admin.pending-validations')
                    ->with('success', 'Notifikasi dibaca');

            default:
                return redirect()->route('dashboard')
                    ->with('success', 'Notifikasi dibaca');
        }
    }

    /**
     * Tandai semua notifikasi sebagai dibaca
     */
    public function markAllRead()
    {
        NotificationService::markAllAsRead(auth()->id());

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca');
    }

    /**
     * Hapus notifikasi
     */
    public function destroy($id)
    {
        $notification = Notification::where('id_notification', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus');
    }
}
