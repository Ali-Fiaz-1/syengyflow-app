<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('targets', function (Blueprint $table) {
            $table->id();
            $table->string('division')->nullable();
            $table->decimal('total_target', 15, 2)->default(0);
            $table->decimal('obtain_target', 15, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->string('unit')->nullable();
            $table->text('comment')->nullable();

            // Employee info
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->string('employee_email');

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Creator info
            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('targets');
    }
};
