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
        // Tambahkan foreign key constraints untuk tabel items
        Schema::table('items', function (Blueprint $table) {
            $table->foreign('id_list')->references('id_list')->on('list_lokasi')->onDelete('cascade');
        });

        // Tambahkan foreign key constraints untuk tabel pengaduan
        Schema::table('pengaduan', function (Blueprint $table) {
            // Ubah id_item menjadi nullable karena bisa null untuk temporary items
            $table->unsignedBigInteger('id_item')->nullable()->change();

            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_petugas')->references('id')->on('users')->onDelete('set null');
            $table->foreign('id_item')->references('id_item')->on('items')->onDelete('set null');
        });

        // Tambahkan foreign key constraints untuk tabel temporary_item
        Schema::table('temporary_item', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_item')->references('id_item')->on('items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropForeign(['id_list']);
        });

        Schema::table('pengaduan', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropForeign(['id_petugas']);
            $table->dropForeign(['id_item']);
        });

        Schema::table('temporary_item', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['id_item']);
        });
    }
};
