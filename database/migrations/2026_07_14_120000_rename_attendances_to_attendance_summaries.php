<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('attendances') && !Schema::hasTable('attendance_summaries')) {
            Schema::rename('attendances', 'attendance_summaries');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('attendance_summaries') && !Schema::hasTable('attendances')) {
            Schema::rename('attendance_summaries', 'attendances');
        }
    }
};
