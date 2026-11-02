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
        Schema::create('employee_details', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id')->nullable();
    $table->string('employee_name');
    $table->string('department');
    $table->string('employee_image_path');
    $table->string('cnic_front_path');
    $table->string('cnic_back_path');
    $table->string('cell_number');
    $table->date('date_of_birth');
$table->string('current_location');
$table->string('permanent_location');
    // Emergency contact
    $table->string('emergency_contact_name');
    $table->string('emergency_relation');
    $table->string('emergency_cnic_front_path');
    $table->string('emergency_cnic_back_path');
    $table->string('emergency_cell_number');
    
    // Bank information
    $table->string('bank_name');
    $table->string('account_title');
    $table->string('account_number');
    $table->string('iban');
    
    $table->timestamps();
    
$table->foreign('user_id')
      ->references('id')
      ->on('users')
      ->nullOnDelete(); // sets user_id to null if user deleted
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_details');
    }
};
