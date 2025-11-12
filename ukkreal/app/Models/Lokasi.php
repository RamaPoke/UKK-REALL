<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';
    protected $primaryKey = 'id_lokasi';

    protected $fillable = [
        'nama_lokasi',
    ];

    /**
     * Relasi ke model ListLokasi (One-to-Many)
     */
    public function listLokasi()
    {
        return $this->hasMany(ListLokasi::class, 'id_lokasi', 'id_lokasi');
    }

    /**
     * Relasi ke model Item melalui ListLokasi
     */
    public function items()
    {
        return $this->hasManyThrough(Item::class, ListLokasi::class, 'id_lokasi', 'id_list', 'id_lokasi', 'id_list');
    }
}
