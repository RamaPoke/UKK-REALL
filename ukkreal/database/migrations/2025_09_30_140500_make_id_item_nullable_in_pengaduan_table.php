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
        Schema::table('pengaduan', function (Blueprint $table) {
            // Ubah kolom id_item menjadi nullable untuk mendukung barang baru
            $table->unsignedBigInteger('id_item')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            // Kembalikan kolom id_item menjadi not nullable
            $table->unsignedBigInteger('id_item')->nullable(false)->change();
        });
    }
};
