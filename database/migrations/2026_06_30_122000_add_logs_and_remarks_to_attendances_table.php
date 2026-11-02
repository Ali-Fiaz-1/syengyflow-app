<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('attendances', function (Blueprint $table) {
            $table->text('checkin_logs')->nullable()->after('absent_days');
            $table->text('deduction_remarks')->nullable()->after('checkin_logs');
        });
    }

    public function down() {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['checkin_logs', 'deduction_remarks']);
        });
    }
};
