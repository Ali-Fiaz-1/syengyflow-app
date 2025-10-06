<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('salesman_tasks', function (Blueprint $table) {
        $table->json('task_priorities')->nullable()->after('tasks');
        $table->enum('overall_priority', ['low', 'medium', 'high'])->default('medium');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salesman_tasks', function (Blueprint $table) {
            //
        });
    }
};
