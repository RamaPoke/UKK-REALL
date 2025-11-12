<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id_notification';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'related_id',
        'related_type',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Relasi ke User (penerima notifikasi)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope untuk notifikasi yang belum dibaca
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope untuk notifikasi user tertentu
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Get link URL based on notification type and related data
     */
    public function getLinkAttribute()
    {
        if (!$this->related_id) {
            return null;
        }

        switch ($this->related_type) {
            case 'pengaduan':
                // Jika user adalah petugas, arahkan ke petugas.pengaduan.show
                // Jika user adalah admin, arahkan ke admin.pengaduan.show
                // Jika user adalah pengguna, arahkan ke pengguna.pengaduan.show
                $role = $this->user->role ?? 'pengguna';
                if ($role === 'petugas') {
                    return route('petugas.pengaduan.show', $this->related_id);
                } elseif ($role === 'admin') {
                    return route('admin.pengaduan.show', $this->related_id);
                } else {
                    return route('pengguna.pengaduan.show', $this->related_id);
                }

            case 'temporary_item':
                // Arahkan ke halaman pending validations (untuk admin)
                return route('admin.pending-validations');

            default:
                return null;
        }
    }
}
