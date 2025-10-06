<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('task_progresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('salesman_tasks')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->json('task_completion')->nullable(); // {"task1":true,"task2":false,...}
            $table->text('comment')->nullable();
            $table->date('date'); // daily progress
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('task_progresses');
    }
};
