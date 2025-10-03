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
    {Schema::table('pending_invoices', function (Blueprint $table) {
    $table->string('email_token', 64)->nullable()->unique();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pending_invoices', function (Blueprint $table) {
            //
        });
    }
};
