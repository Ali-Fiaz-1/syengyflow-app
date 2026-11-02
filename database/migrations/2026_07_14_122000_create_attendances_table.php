<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('date');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->string('verification_mode')->default('manual');
            $table->enum('status', ['present', 'late', 'absent']);
            $table->text('late_remarks')->nullable();
            $table->timestamps();

            // Foreign Key with custom constraint name to avoid duplicate key error
            $table->foreign('user_id', 'daily_attendances_user_id_foreign')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // Unique composite index
            $table->unique(['user_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
