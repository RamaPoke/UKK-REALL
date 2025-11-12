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
            // Add validation status field with enum values
            $table->enum('validation_status', ['pending', 'petugas_approved', 'admin_approved', 'rejected'])
                ->default('pending')
                ->after('status');

            // Add rejection reason field
            $table->text('rejection_reason')->nullable()->after('validation_status');

            // Add petugas and admin IDs for tracking who validated
            $table->unsignedBigInteger('approved_by_petugas')->nullable()->after('rejection_reason');
            $table->unsignedBigInteger('approved_by_admin')->nullable()->after('approved_by_petugas');

            // Add foreign key constraints
            $table->foreign('approved_by_petugas')->references('id_petugas')->on('petugas')->onDelete('set null');
            $table->foreign('approved_by_admin')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temporary_item', function (Blueprint $table) {
            $table->dropForeign(['approved_by_petugas']);
            $table->dropForeign(['approved_by_admin']);
            $table->dropColumn(['validation_status', 'rejection_reason', 'approved_by_petugas', 'approved_by_admin']);
        });
    }
};
