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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('id_notification');
            $table->unsignedBigInteger('user_id'); // Penerima notifikasi
            $table->string('type'); // 'item_approved', 'item_rejected', 'pengaduan_updated', etc.
            $table->string('title'); // Judul notifikasi
            $table->text('message'); // Isi pesan
            $table->unsignedBigInteger('related_id')->nullable(); // ID pengaduan/item terkait
            $table->string('related_type')->nullable(); // 'pengaduan', 'temporary_item', etc.
            $table->boolean('is_read')->default(false); // Sudah dibaca atau belum
            $table->timestamp('read_at')->nullable(); // Waktu dibaca
            $table->timestamps();

            // Foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Index untuk performa
            $table->index(['user_id', 'is_read']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
