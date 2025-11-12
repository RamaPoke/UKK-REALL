<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListLokasi extends Model
{
    use HasFactory;

    protected $table = 'list_lokasi';
    protected $primaryKey = 'id_list';

    protected $fillable = [
        'nama_lokasi',
        'id_lokasi',
    ];

    /**
     * Relasi ke model Lokasi (Many-to-One)
     */
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }

    /**
     * Relasi ke model Item (One-to-Many)
     */
    public function items()
    {
        return $this->hasMany(Item::class, 'id_list', 'id_list');
    }
}
