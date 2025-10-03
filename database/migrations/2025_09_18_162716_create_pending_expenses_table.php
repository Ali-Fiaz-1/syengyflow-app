<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pending_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique();
            $table->foreignId('employee_id')->constrained();
            $table->json('data');
            $table->string('team_lead_email');
            $table->string('team_lead_name');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pending_expenses');
    }
};