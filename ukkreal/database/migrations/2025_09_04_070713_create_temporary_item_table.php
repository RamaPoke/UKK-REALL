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
        Schema::create('temporary_item', function (Blueprint $table) {
            $table->id('id_temporary');
            $table->string('nama_barang_baru');
            $table->string('lokasi_barang_baru');
            $table->text('deskripsi')->nullable();
            $table->enum('kondisi', ['baik', 'rusak', 'maintenance'])->default('baik');
            $table->string('foto')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('id_item')->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); // user yang mengajukan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temporary_item');
    }
};
