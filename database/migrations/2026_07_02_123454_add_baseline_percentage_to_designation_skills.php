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
        Schema::table('designation_skills', function (Blueprint $table) {
            $table->decimal('baseline_knowledge_percentage', 5, 2)->nullable()->after('knowledge_percentage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('designation_skills', function (Blueprint $table) {
            $table->dropColumn('baseline_knowledge_percentage');
        });
    }
};
