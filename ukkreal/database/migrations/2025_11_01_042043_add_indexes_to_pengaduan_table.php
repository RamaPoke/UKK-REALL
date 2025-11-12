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
            // Tambahkan index untuk kolom yang sering di-query
            $table->index('status');
            $table->index('id_petugas');
            $table->index('id_user');
            $table->index('id_item');
            $table->index('tgl_pengaduan');

            // Composite index untuk query yang sering menggunakan kombinasi kolom
            $table->index(['status', 'id_petugas']);
            $table->index(['status', 'tgl_pengaduan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['status']);
            $table->dropIndex(['id_petugas']);
            $table->dropIndex(['id_user']);
            $table->dropIndex(['id_item']);
            $table->dropIndex(['tgl_pengaduan']);
            $table->dropIndex(['status', 'id_petugas']);
            $table->dropIndex(['status', 'tgl_pengaduan']);
        });
    }
};
