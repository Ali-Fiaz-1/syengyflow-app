<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   public function up(): void
{
  Schema::create('salary_slips', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')
          ->nullable() // allow null
          ->constrained()
          ->nullOnDelete(); // keeps slips when user deleted

    $table->string('month');

    // Employee details
    $table->string('employee_name');
    $table->string('employee_id');
    $table->string('designation');
    $table->string('department');
    $table->string('division')->nullable();

    // Earnings
    $table->decimal('basic_salary', 10, 2)->default(0);
    $table->decimal('house_rent_allowance', 10, 2)->default(0);
    $table->integer('transport_allowance')->default(0);
    $table->integer('conveyance_allowance')->default(0);
    $table->integer('mobile_allowance')->default(0);
    $table->integer('sales_allowance')->default(0);
    $table->integer('other_allowance')->default(0);
    $table->integer('total_allowances')->default(0);

    // Deductions
    $table->integer('advance_payment_deduction')->default(0);
    $table->integer('total_deductions')->default(0);

    // Reimbursements
    $table->integer('medical_reimbursement')->default(0);
    $table->integer('food_reimbursement')->default(0);
    $table->integer('telephone_reimbursement')->default(0);
    $table->integer('other_reimbursement')->default(0);
    $table->integer('total_reimbursements')->default(0);

    // Totals
    $table->integer('gross_salary');
    $table->integer('net_salary');

    $table->timestamps();
});

}


    public function down(): void
    {
        Schema::dropIfExists('salary_slips');
    }
};