<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemporaryItem extends Model
{
    use HasFactory;

    protected $table = 'temporary_item';
    protected $primaryKey = 'id_temporary';

    protected $fillable = [
        'nama_barang_baru',
        'id_list',
        'deskripsi',
        'foto',
        'id_item',        // ID item yang sudah di-approve (jika sudah jadi item resmi)
        'user_id'         // User yang mengajukan barang baru
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['foto_url'];

    /**
     * Relasi ke model Item (Many-to-One)
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'id_item', 'id_item');
    }

    /**
     * Relasi ke model User (Many-to-One)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relasi ke ListLokasi (Sub Lokasi)
     */
    public function listLokasi()
    {
        return $this->belongsTo(ListLokasi::class, 'id_list', 'id_list');
    }

    /**
     * Alias untuk listLokasi - untuk konsistensi penamaan
     */
    public function subLokasi()
    {
        return $this->belongsTo(ListLokasi::class, 'id_list', 'id_list');
    }

    /**
     * Relasi ke pengaduan yang menggunakan temporary item ini
     */
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class, 'id_temporary', 'id_temporary');
    }

    /**
     * Relasi ke model Lokasi melalui Item dan ListLokasi
     */
    public function lokasi()
    {
        return $this->hasOneThrough(Lokasi::class, Item::class, 'id', 'id', 'item_id', 'list_lokasi_id')
            ->join('list_lokasi', 'list_lokasi.id', '=', 'items.list_lokasi_id');
    }

    /**
     * Get the full URL for the item's photo.
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return url('storage/' . $this->foto);
        }
        return null;
    }
}
