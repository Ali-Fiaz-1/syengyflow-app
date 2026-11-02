<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('snake_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('score');
            $table->integer('level');
            $table->integer('food_eaten');
            $table->integer('time_played');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('snake_scores');
    }
};