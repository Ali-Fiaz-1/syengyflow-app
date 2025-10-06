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
    Schema::table('task_progress', function (Blueprint $table) {
        $table->json('task_completion')->nullable()->after('user_id');
    });
}

public function down(): void
{
    Schema::table('task_progress', function (Blueprint $table) {
        $table->dropColumn('task_completion');
    });
}

};
