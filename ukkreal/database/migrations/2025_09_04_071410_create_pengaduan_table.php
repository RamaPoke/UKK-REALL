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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');
            $table->string('nama_pengaduan');
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->string('foto')->nullable();
            $table->enum('status', ['Diajukan', 'Disetujui', 'Ditolak', 'Diproses', 'Selesai'])->default('Diajukan');
            $table->unsignedBigInteger('id_user'); // Hapus constraint dulu
            $table->unsignedBigInteger('id_petugas')->nullable(); // Hapus constraint dulu
            $table->unsignedBigInteger('id_item'); // Hapus constraint dulu
            $table->date('tgl_pengaduan');
            $table->date('tgl_selesai')->nullable();
            $table->text('saran_petugas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('pengaduan');
        Schema::enableForeignKeyConstraints();
    }
};
