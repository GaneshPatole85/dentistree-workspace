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
            if (!Schema::hasColumn('appointments', 'visited_at')) {
                $table->timestamp('visited_at')->nullable()->after('cancelled_at');
            }
            if (!Schema::hasColumn('appointments', 'visit_token')) {
                $table->string('visit_token', 64)->nullable()->unique()->after('action_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'visit_token')) {
                $table->dropUnique(['visit_token']);
                $table->dropColumn('visit_token');
            }
            if (Schema::hasColumn('appointments', 'visited_at')) {
                $table->dropColumn('visited_at');
            }
        });
    }
};
