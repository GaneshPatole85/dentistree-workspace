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
            $table->integer('age')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('appointment_type')->nullable();
            $table->enum('urgency', ['routine', 'urgent', 'emergency'])->nullable();
            $table->text('medical_history')->nullable();
            $table->text('previous_dental_work')->nullable();
            $table->text('chief_complaint')->nullable();
            $table->string('referral_source')->nullable();
            $table->enum('previous_visit', ['yes', 'no'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn([
                'age',
                'gender', 
                'preferred_date',
                'appointment_type',
                'urgency',
                'medical_history',
                'previous_dental_work',
                'chief_complaint',
                'referral_source',
                'previous_visit'
            ]);
        });
    }
};
