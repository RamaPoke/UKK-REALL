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
            $table->unsignedBigInteger('id_sub_lokasi')->nullable()->after('lokasi');
            $table->boolean('is_temporary')->default(false)->after('id_temporary')->comment('True jika barang baru (temporary)');

            $table->foreign('id_sub_lokasi')->references('id_list')->on('list_lokasi')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropForeign(['id_sub_lokasi']);
            $table->dropColumn(['id_sub_lokasi', 'is_temporary']);
        });
    }
};
