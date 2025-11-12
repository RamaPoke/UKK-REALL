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
            // Hapus kolom is_temporary karena redundan
            // Bisa digantikan dengan cek: id_temporary IS NOT NULL
            $table->dropColumn('is_temporary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            // Restore kolom is_temporary jika rollback
            $table->boolean('is_temporary')->default(false)->after('id_temporary');
        });
    }
};
