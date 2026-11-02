<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('attendances', function (Blueprint $table) {
            $table->decimal('total_salary', 10, 2)->default(0)->after('basic_salary');
        });
    }

    public function down() {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('total_salary');
        });
    }
};
