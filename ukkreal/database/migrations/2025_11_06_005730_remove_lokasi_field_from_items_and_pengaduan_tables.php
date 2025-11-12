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
        // Hapus field lokasi (string) dari table items
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('lokasi');
        });

        // Hapus field lokasi (string) dari table pengaduan
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropColumn('lokasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan field lokasi ke table items
        Schema::table('items', function (Blueprint $table) {
            $table->string('lokasi')->nullable()->after('deskripsi');
        });

        // Kembalikan field lokasi ke table pengaduan
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->string('lokasi')->after('deskripsi');
        });
    }
};
