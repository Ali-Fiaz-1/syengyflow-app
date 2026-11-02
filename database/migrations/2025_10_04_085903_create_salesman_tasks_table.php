<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
  Schema::create('salesman_tasks', function (Blueprint $table) {
    $table->id();
    $table->string('title')->nullable();
    $table->text('description')->nullable();
    $table->json('tasks')->nullable();
    $table->json('task_priorities')->nullable();
    $table->json('assigned_to')->nullable();
    $table->unsignedBigInteger('team_lead_id')->nullable();
    $table->string('department')->nullable();
    $table->enum('task_type', ['daily','weekly','monthly','custom'])->nullable();
    $table->date('start_date')->nullable();
    $table->date('end_date')->nullable();
    $table->enum('status', ['pending','in_progress','completed'])->default('pending');
    $table->time('start_time')->nullable();
    $table->time('end_time')->nullable();
    $table->enum('overall_priority', ['low','medium','high'])->nullable();
    $table->string('target', 500)->nullable();
    $table->timestamps();
    });
    }


    public function down(): void {
        Schema::dropIfExists('salesman_tasks');
    }
};
