<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'item';
    protected $fillable = [
        'nama_item',
        'lokasi',
        'deskripsi',
        // Tambahkan field lain sesuai kebutuhan
    ];
}
