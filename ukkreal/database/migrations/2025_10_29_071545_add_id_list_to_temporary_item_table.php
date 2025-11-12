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
        Schema::table('temporary_item', function (Blueprint $table) {
            $table->unsignedBigInteger('id_list')->nullable()->after('nama_barang_baru');
            $table->foreign('id_list')->references('id_list')->on('list_lokasi')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temporary_item', function (Blueprint $table) {
            $table->dropForeign(['id_list']);
            $table->dropColumn('id_list');
        });
    }
};
