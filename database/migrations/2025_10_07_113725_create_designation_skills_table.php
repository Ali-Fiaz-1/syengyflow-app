<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('designation_skills', function (Blueprint $table) {
            $table->id();
            $table->string('division');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->string('employee_email');
            $table->string('designation');
            $table->decimal('knowledge_percentage', 5, 2);
            $table->text('comment')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('designation_skills');
    }
};
