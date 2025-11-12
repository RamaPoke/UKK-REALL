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
            $table->string('kode_item')->nullable()->unique()->after('id_item');
            $table->enum('kondisi', ['baik', 'rusak', 'maintenance'])->default('baik')->after('lokasi');
            $table->text('keterangan')->nullable()->after('kondisi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['kode_item', 'kondisi', 'keterangan']);
        });
    }
};
