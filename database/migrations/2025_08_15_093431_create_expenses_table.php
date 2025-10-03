<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();

            $table->string('division_code');             // OES, OG, AT, OT, OTR
            $table->string('tracking_number');           // e.g. OES001
            $table->date('date');

            $table->string('approved_by')->nullable();

            // Project & Client Info
            $table->string('project_name');
            $table->string('client_name')->nullable();
            $table->unsignedBigInteger('po_id')->nullable();
            $table->string('po_number')->nullable();

            // Expense Categories
            $table->string('expense_category');              // Office_Expense | Project_Expense | Personal_Expense
            $table->string('expense_subcategory')->nullable();
            $table->string('expense_nested_subcategory')->nullable();

            // Financials
            $table->decimal('amount', 15, 2);
            $table->enum('bill_status', ['Available','Not Available','Pending']);
            $table->enum('mode_of_payment', ['Cash','Cheque','Online']);

            // Paid By
            $table->string('paid_by');
            $table->string('paid_by_other')->nullable();

            // Expense Status

            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['division_code','tracking_number']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('expenses');
    }
};
