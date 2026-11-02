<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      Schema::create('pending_invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
    $table->string('employee_name');
    $table->string('employee_email');
    $table->string('division_code');
    $table->date('date');
    $table->decimal('po_amount', 15, 2)->nullable();
$table->decimal('total_received', 15, 2)->nullable();
$table->decimal('remaining_amount', 15, 2)->nullable();
    $table->string('project_name');
    $table->string('client_name')->nullable();
    $table->unsignedBigInteger('po_id')->nullable();
    $table->string('po_number')->nullable();
    $table->decimal('amount', 15, 2);
    $table->enum('mode_of_payment', ['Cash','Cheque','Online']);
    $table->text('comment')->nullable();
    $table->timestamps();
    $table->string('status')->default('pending');
$table->text('rejection_reason')->nullable();

});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pending_invoices');
    }
};
