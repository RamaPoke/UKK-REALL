<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';
    protected $primaryKey = 'id_item';

    protected $fillable = [
        'nama_item',
        'deskripsi',
        'lokasi',
        'foto',
        'id_list',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['foto_url'];

    /**
     * Relasi ke model ListLokasi (Many-to-One)
     */
    public function listLokasi()
    {
        return $this->belongsTo(ListLokasi::class, 'id_list', 'id_list');
    }

    /**
     * Relasi ke model TemporaryItem (One-to-Many)
     */
    public function temporaryItems()
    {
        return $this->hasMany(TemporaryItem::class, 'id_item', 'id_item');
    }

    /**
     * Relasi ke model Pengaduan (One-to-Many)
     */
    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'id_item', 'id_item');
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
