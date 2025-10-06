<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('task_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('salesman_tasks')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->tinyInteger('task_number'); // 1 to 8
            $table->decimal('percentage', 5, 2)->default(0); // progress %
            $table->text('comment')->nullable(); // optional comment
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_progress');
    }
};
