<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Employee user
            $table->unsignedBigInteger('user_id')->nullable(); // allow null
            // Admin who created
            $table->unsignedBigInteger('created_by')->nullable();

            // Employee information
            $table->string('employee_id')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('division')->nullable();
            $table->string('department')->nullable();
            $table->decimal('basic_salary', 10, 2)->nullable();

            // Attendance period
            $table->date('attendance_date')->nullable();
            $table->string('month', 20)->nullable();
            $table->year('year')->nullable();

            // Attendance summary
            $table->integer('total_working_days')->default(0);
            $table->integer('on_time_days')->default(0);
            $table->integer('late_less_15')->default(0);
            $table->integer('late_more_15')->default(0);
            $table->integer('absent_days')->default(0);
            $table->integer('leave_count')->default(0);

            // Salary & performance
            $table->decimal('salary_deduction', 10, 2)->default(0);
            $table->decimal('final_salary', 10, 2)->default(0);
            $table->decimal('attendance_percentage', 5, 2)->default(0);

            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down() {
        Schema::dropIfExists('attendances');
    }
};
