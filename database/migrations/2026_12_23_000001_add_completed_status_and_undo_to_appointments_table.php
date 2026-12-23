<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending', 'confirmed', 'cancelled', 'completed', 'no_show') NOT NULL DEFAULT 'pending'");
        } elseif ($driver === 'sqlite') {
            Schema::table('appointments', function (Blueprint $table) {
                $table->string('status', 32)->default('pending')->change();
            });
        }

        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('cancelled_at');
            }
            if (!Schema::hasColumn('appointments', 'undo_token')) {
                $table->string('undo_token', 64)->nullable()->unique()->after('visit_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'undo_token')) {
                $table->dropUnique(['undo_token']);
                $table->dropColumn('undo_token');
            }
            if (Schema::hasColumn('appointments', 'completed_at')) {
                $table->dropColumn('completed_at');
            }
        });

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::table('appointments')
                ->whereIn('status', ['completed', 'no_show'])
                ->update(['status' => 'confirmed']);

            DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending'");
        } elseif ($driver === 'sqlite') {
            Schema::table('appointments', function (Blueprint $table) {
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending')->change();
            });
        }
    }
};
