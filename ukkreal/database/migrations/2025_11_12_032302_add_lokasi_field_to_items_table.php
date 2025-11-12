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
        Schema::table('items', function (Blueprint $table) {
            // Check if column doesn't exist before adding
            if (!Schema::hasColumn('items', 'lokasi')) {
                $table->string('lokasi')->nullable()->after('deskripsi')->comment('Nama spesifik ruangan/lokasi barang');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'lokasi')) {
                $table->dropColumn('lokasi');
            }
        });
    }
};
