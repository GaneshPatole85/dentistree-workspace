<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'status')) {
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending')->after('message');
            }
            if (!Schema::hasColumn('appointments', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('appointments', 'doctor_notes')) {
                $table->text('doctor_notes')->nullable()->after('confirmed_at');
            }
        });
    }

    public function down()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $columns = array_filter(['confirmed_at', 'doctor_notes'], fn ($col) => Schema::hasColumn('appointments', $col));
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
