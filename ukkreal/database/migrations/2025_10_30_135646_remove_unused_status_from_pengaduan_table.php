<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing records with removed statuses to 'Diajukan'
        DB::table('pengaduan')
            ->whereIn('status', ['Menunggu Validasi Admin', 'Perlu Revisi'])
            ->update(['status' => 'Diajukan']);

        // Remove 'Menunggu Validasi Admin' and 'Perlu Revisi' from enum
        DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('Diajukan', 'Disetujui', 'Ditolak', 'Diproses', 'Selesai') DEFAULT 'Diajukan'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back the removed statuses
        DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('Diajukan', 'Menunggu Validasi Admin', 'Disetujui', 'Ditolak', 'Diproses', 'Perlu Revisi', 'Selesai') DEFAULT 'Diajukan'");
    }
};
