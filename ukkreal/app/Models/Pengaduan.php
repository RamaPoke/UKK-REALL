<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaduan extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'pengaduan';

    /**
     * The primary key for the model.
     */
    protected $primaryKey = 'id_pengaduan';

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id_pengaduan';
    }

    /**
     * Status yang valid untuk pengaduan
     */
    const STATUS_DIAJUKAN = 'Diajukan';
    const STATUS_MENUNGGU_VALIDASI = 'Menunggu Validasi Admin';
    const STATUS_DISETUJUI = 'Disetujui';
    const STATUS_DITOLAK = 'Ditolak';
    const STATUS_DIPROSES = 'Diproses';
    const STATUS_PERLU_REVISI = 'Perlu Revisi';
    const STATUS_SELESAI = 'Selesai';

    /**
     * Kolom yang bisa diisi melalui mass-assignment
     */
    protected $fillable = [
        'nama_pengaduan',
        'deskripsi',
        'lokasi',
        'id_sub_lokasi',
        'foto',
        'status',
        'id_user',
        'id_petugas',
        'id_item',
        'id_temporary',
        'tgl_pengaduan',
        'tgl_diproses',
        'tgl_selesai',
        'saran_petugas',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'tgl_pengaduan' => 'date',
        'tgl_diproses' => 'datetime',
        'tgl_selesai' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['foto_url'];

    /**
     * Get the full URL for the foto attribute
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            // Handle both formats: 'pengaduan/file.jpg' or just 'file.jpg'
            if (str_starts_with($this->foto, 'pengaduan/')) {
                return url('storage/' . $this->foto);
            } else {
                return url('storage/pengaduan/' . $this->foto);
            }
        }
        return null;
    }

    /**
     * Relasi ke pengguna yang membuat pengaduan
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    /**
     * Relasi ke petugas yang menangani pengaduan
     */
    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas', 'id');
    }

    /**
     * Relasi ke petugas yang menangani pengaduan (dari tabel petugas)
     */
    public function petugasHandled()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    /**
     * Relasi ke item yang terlibat dalam pengaduan (jika ada)
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item', 'id_item');
    }

    /**
     * Relasi ke lokasi pengaduan
     */
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }

    /**
     * Relasi ke sub lokasi pengaduan
     */
    public function subLokasi()
    {
        return $this->belongsTo(ListLokasi::class, 'id_sub_lokasi', 'id_list');
    }

    /**
     * Relasi ke temporary item (jika pengaduan mengajukan barang baru)
     */
    public function temporaryItem()
    {
        return $this->belongsTo(TemporaryItem::class, 'id_temporary', 'id_temporary');
    }
}
