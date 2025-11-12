<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Menghapus kolom validasi dari temporary_item karena sudah menggunakan
     * status di tabel pengaduan untuk tracking semua proses
     */
    public function up(): void
    {
        Schema::table('temporary_item', function (Blueprint $table) {
            // Drop foreign keys dulu sebelum drop column
            $table->dropForeign(['approved_by_petugas']);
            $table->dropForeign(['approved_by_admin']);

            // Hapus kolom yang tidak diperlukan lagi
            $table->dropColumn([
                'validation_status',      // Status sudah ada di tabel pengaduan
                'rejection_reason',       // Alasan penolakan bisa di saran_petugas (tabel pengaduan)
                'approved_by_petugas',    // Tracking ada di id_petugas (tabel pengaduan)
                'approved_by_admin',      // Tidak perlu tracking terpisah
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temporary_item', function (Blueprint $table) {
            // Kembalikan kolom jika rollback
            $table->enum('validation_status', ['pending', 'petugas_approved', 'admin_approved', 'rejected'])
                ->default('pending')
                ->after('kondisi');
            $table->text('rejection_reason')->nullable()->after('validation_status');
            $table->bigInteger('approved_by_petugas')->unsigned()->nullable()->after('rejection_reason');
            $table->bigInteger('approved_by_admin')->unsigned()->nullable()->after('approved_by_petugas');

            // Foreign keys
            $table->foreign('approved_by_petugas')->references('id_petugas')->on('petugas')->onDelete('set null');
            $table->foreign('approved_by_admin')->references('id')->on('users')->onDelete('set null');
        });
    }
};
