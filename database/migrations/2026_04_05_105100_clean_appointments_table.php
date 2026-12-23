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
        Schema::table('appointments', function (Blueprint $table) {
            // Drop the old message column first
            $table->dropColumn('message');
            
            // Rename chief_complaint to message
            $table->renameColumn('chief_complaint', 'message');
            
            // Remove unwanted/extra columns
            $table->dropColumn([
                'medical_history',
                'previous_dental_work',
                'referral_source',
                'previous_visit',
                'confirmed_at',
                'doctor_notes'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Reverse the rename
            $table->renameColumn('message', 'chief_complaint');
            
            // Add back the old message column
            $table->text('message')->nullable();
            
            // Add back the removed columns
            $table->text('medical_history')->nullable();
            $table->text('previous_dental_work')->nullable();
            $table->string('referral_source')->nullable();
            $table->enum('previous_visit', ['yes', 'no'])->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->text('doctor_notes')->nullable();
        });
    }
};
