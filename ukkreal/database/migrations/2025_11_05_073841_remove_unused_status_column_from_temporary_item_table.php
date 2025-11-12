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
            // Drop the unused 'status' column
            // This column is no longer used since 'validation_status' handles all status tracking
            $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temporary_item', function (Blueprint $table) {
            // Re-add the status column if rollback is needed
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('foto');
        });
    }
};
