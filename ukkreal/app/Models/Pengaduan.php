<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_pengaduan',
        'deskripsi',
        'lokasi',
        'foto',
        'status',
        'petugas_id',
        'item_id',
        'tanggal_pengaduan',    
        // Tambahkan field lain sesuai kebutuhan
    ];
}
