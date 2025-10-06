<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('salesman_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable(); // task title
            $table->text('description')->nullable(); // optional description
            $table->json('tasks')->nullable(); // task1..task8 stored as JSON
            $table->json('assigned_to'); // array of user IDs
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status',['pending','in_progress','completed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('salesman_tasks');
    }
};
