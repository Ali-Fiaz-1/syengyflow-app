<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('employee_id')->unique();
            $table->enum('department', ['OES','OTT','AT','OT','OTR']);
            $table->decimal('initial_balance', 15, 2)->default(0);   // “Total Rupees”
            $table->decimal('remaining_balance', 15, 2)->default(0); // auto calc
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('employees');
    }
};
