<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pending_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->enum('department', ['OES', 'OG', 'AT', 'OT', 'OTR']);
            $table->string('project_name');
            $table->string('client_name');
            $table->string('user_email');
            $table->text('description')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->date('po_date');
            $table->date('expected_delivery_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pending_purchase_orders');
    }
};
