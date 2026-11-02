<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employee_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('evaluator_id')->constrained('users')->onDelete('cascade');
            $table->string('designation');
            
            // Attributes (each out of 10)
            $table->integer('quality_of_work')->default(0);
            $table->integer('synchronization')->default(0);
            $table->integer('punctuality')->default(0);
            $table->integer('job_knowledge')->default(0);
            $table->integer('learning_interest')->default(0);
            $table->integer('problem_solving')->default(0);
            $table->integer('team_contribution')->default(0);
            $table->integer('feedback_response')->default(0);
            $table->integer('leadership')->default(0);
            $table->integer('innovation')->default(0);
            $table->integer('work_motivation')->default(0);
            $table->string('department');
            $table->dateTime('evaluation_date')->nullable();
            $table->text('comments')->nullable();
            $table->float('total_score')->default(0);
            $table->float('percentage')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('employee_evaluations');
    }
};
