<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Kirim notifikasi ke user
     */
    public static function send($userId, $type, $title, $message, $relatedId = null, $relatedType = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_id' => $relatedId,
            'related_type' => $relatedType,
            'is_read' => false,
        ]);
    }

    /**
     * Notifikasi: Item Temporary APPROVED oleh Admin
     */
    public static function notifyItemApproved($userId, $itemName, $pengaduanId)
    {
        return self::send(
            $userId,
            'item_approved',
            '✅ Barang Baru Disetujui!',
            "Barang '{$itemName}' telah disetujui oleh Admin dan ditambahkan ke sistem.",
            $pengaduanId,
            'pengaduan'
        );
    }

    /**
     * Notifikasi: Item Temporary REJECTED oleh Admin
     */
    public static function notifyItemRejected($userId, $itemName, $pengaduanId)
    {
        return self::send(
            $userId,
            'item_rejected',
            '❌ Barang Baru Ditolak',
            "Barang '{$itemName}' ditolak oleh Admin. Pengaduan Anda masih dapat diproses.",
            $pengaduanId,
            'pengaduan'
        );
    }

    /**
     * Notifikasi: Status Pengaduan Updated (Diproses/Selesai)
     */
    public static function notifyPengaduanStatusUpdated($userId, $pengaduanTitle, $newStatus, $pengaduanId)
    {
        $emoji = match ($newStatus) {
            'Diproses' => '🔧',
            'Selesai' => '✅',
            'Ditolak' => '❌',
            default => '📢',
        };

        return self::send(
            $userId,
            'pengaduan_status_updated',
            "{$emoji} Status Pengaduan Diperbarui",
            "Pengaduan '{$pengaduanTitle}' telah diperbarui menjadi: {$newStatus}",
            $pengaduanId,
            'pengaduan'
        );
    }

    /**
     * Notifikasi: Pengaduan Ditugaskan ke Petugas
     */
    public static function notifyPengaduanAssigned($userId, $pengaduanTitle, $petugasName, $pengaduanId)
    {
        return self::send(
            $userId,
            'pengaduan_assigned',
            '👤 Pengaduan Ditugaskan',
            "Pengaduan '{$pengaduanTitle}' telah ditugaskan ke Petugas: {$petugasName}",
            $pengaduanId,
            'pengaduan'
        );
    }

    /**
     * Notifikasi: Tanggapan Baru dari Petugas
     */
    public static function notifyNewResponse($userId, $pengaduanTitle, $pengaduanId)
    {
        return self::send(
            $userId,
            'new_response',
            '💬 Tanggapan Baru',
            "Petugas telah memberikan tanggapan baru pada pengaduan '{$pengaduanTitle}'",
            $pengaduanId,
            'pengaduan'
        );
    }

    /**
     * Notifikasi: Barang Baru Perlu Validasi (untuk Admin)
     */
    public static function notifyAdminNewItem($itemName, $userName, $temporaryItemId)
    {
        // Kirim notifikasi ke semua admin
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            self::send(
                $admin->id,
                'new_item_validation',
                '🔔 Barang Baru Perlu Validasi',
                "User '{$userName}' mengajukan barang baru '{$itemName}' yang memerlukan validasi Anda.",
                $temporaryItemId,
                'temporary_item'
            );
        }
    }

    /**
     * Notifikasi: Pengaduan Baru Masuk (untuk Petugas)
     */
    public static function notifyPetugasNewPengaduan($pengaduanTitle, $userName, $pengaduanId)
    {
        // Kirim notifikasi ke semua petugas
        $petugas = User::where('role', 'petugas')->get();

        foreach ($petugas as $ptg) {
            self::send(
                $ptg->id,
                'new_pengaduan',
                '📢 Pengaduan Baru Masuk',
                "Pengaduan baru '{$pengaduanTitle}' dari {$userName} perlu ditangani.",
                $pengaduanId,
                'pengaduan'
            );
        }
    }

    /**
     * Mark all notifications as read for a user
     */
    public static function markAllAsRead($userId)
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Get unread count for user
     */
    public static function getUnreadCount($userId)
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get recent notifications for user
     */
    public static function getRecent($userId, $limit = 10)
    {
        return Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get all notifications for user (paginated)
     */
    public static function getUserNotifications($userId, $perPage = 20)
    {
        return Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Mark single notification as read
     */
    public static function markAsRead($notificationId)
    {
        return Notification::where('id_notification', $notificationId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
}
