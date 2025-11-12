<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Hapus lokasi_barang_baru karena duplikat dengan relasi id_list
        // Sekarang menggunakan relasi: temporary_item -> list_lokasi -> lokasi
        Schema::table('temporary_item', function (Blueprint $table) {
            if (Schema::hasColumn('temporary_item', 'lokasi_barang_baru')) {
                $table->dropColumn('lokasi_barang_baru');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temporary_item', function (Blueprint $table) {
            $table->string('lokasi_barang_baru');
        });
    }
};
