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
        Schema::table('users', function (Blueprint $table) {
            // Hapus field yang tidak digunakan
            $table->dropColumn(['nomor_identitas', 'no_telp', 'remember_token']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kembalikan field jika rollback
            $table->string('nomor_identitas', 20)->nullable()->unique()->after('role');
            $table->string('no_telp', 15)->nullable()->after('nomor_identitas');
            $table->rememberToken();
        });
    }
};
