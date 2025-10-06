<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('task_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('task_progress', 'approval_status')) {
                $table->enum('approval_status', ['pending', 'approved', 'rejected'])
                      ->default('pending')
                      ->after('comment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('task_progress', function (Blueprint $table) {
            if (Schema::hasColumn('task_progress', 'approval_status')) {
                $table->dropColumn('approval_status');
            }
        });
    }
};
