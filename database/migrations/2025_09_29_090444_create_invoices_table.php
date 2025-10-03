<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
   $table->string('employee_name');
            $table->string('employee_email');
            $table->string('division_code');             // OES, OG, AT, OT, OTR
            $table->date('date');
$table->decimal('po_amount', 15, 2)->default(0);
$table->decimal('total_received', 15, 2)->default(0);
$table->decimal('remaining_amount', 15, 2)->default(0);
            // Project & Client Info
            $table->string('project_name');
            $table->string('client_name')->nullable();
            $table->unsignedBigInteger('po_id')->nullable();
            $table->string('po_number')->nullable();

           

            // Financials
            $table->decimal('amount', 15, 2);
            $table->enum('mode_of_payment', ['Cash','Cheque','Online']);

         

            // Expense Status

            $table->text('comment')->nullable();
            $table->timestamps();

        });
    }
    public function down(): void {
        Schema::dropIfExists('invoices');
    }
};
