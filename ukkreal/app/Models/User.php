<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pengaduan> $pengaduans
 * @property-read \App\Models\Petugas|null $petugas
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Notification> $notifications
 * @method \Illuminate\Database\Eloquent\Relations\HasMany pengaduans()
 * @method \Illuminate\Database\Eloquent\Relations\HasOne petugas()
 * @method \Illuminate\Database\Eloquent\Relations\HasMany notifications()
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Primary key untuk tabel users (default id)
     */
    // protected $primaryKey = 'id'; // Laravel default

    /**
     * Kolom yang bisa diisi secara mass-assignment
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Cast untuk kolom tertentu
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke tabel pengaduans (pengguna yang membuat pengaduan)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Pengaduan>
     */
    public function pengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_user');
    }

    /**
     * Relasi ke data petugas (jika user adalah petugas)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Petugas>
     */
    public function petugas(): HasOne
    {
        return $this->hasOne(Petugas::class, 'user_id', 'id');
    }

    /**
     * Relasi ke notifications (notifikasi yang diterima user)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Notification>
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    /**
     * Get unread notifications count
     * 
     * @return int
     */
    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->unread()->count();
    }

    /**
     * Helper untuk mengecek role
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPetugas()
    {
        return $this->role === 'petugas';
    }

    public function isPengguna()
    {
        return $this->role === 'pengguna';
    }
}
