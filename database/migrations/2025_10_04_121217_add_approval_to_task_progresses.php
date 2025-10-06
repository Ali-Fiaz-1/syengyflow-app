<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
    Schema::table('task_progresses', function (Blueprint $table) {
        $table->enum('approval_status', ['pending','approved','rejected'])
              ->default('pending')->after('comment');
    });
}

public function down(): void {
    Schema::table('task_progresses', function (Blueprint $table) {
        $table->dropColumn('approval_status');
    });
}

};
