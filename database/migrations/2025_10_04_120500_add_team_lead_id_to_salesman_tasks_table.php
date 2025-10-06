<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salesman_tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('salesman_tasks', 'team_lead_id')) {
                $table->unsignedBigInteger('team_lead_id')->nullable()->after('assigned_to');
            }
        });
    }

    public function down(): void
    {
        Schema::table('salesman_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('salesman_tasks', 'team_lead_id')) {
                $table->dropColumn('team_lead_id');
            }
        });
    }
};
