<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Player Level History
        if (!Schema::hasTable('player_level_history')) {
            Schema::create('player_level_history', function (Blueprint $table) {
                $table->string('id_history')->primary();
                $table->string('fk_id_level');
                $table->string('fk_nama_player');
                $table->foreign('fk_id_level')->references('id_level')->on('level')->onDelete('cascade');
                $table->foreign('fk_nama_player')->references('id_player')->on('player')->onDelete('cascade');
                $table->timestamps();
            });
        }

        // Main Pause
        if (!Schema::hasTable('main_pause')) {
            Schema::create('main_pause', function (Blueprint $table) {
                $table->id('id_main_pause');
                $table->string('id_main');
                $table->unsignedBigInteger('id_pause');
                $table->foreign('id_main')->references('id_main')->on('main')->onDelete('cascade');
                $table->foreign('id_pause')->references('id_pause')->on('pause')->onDelete('cascade');
                $table->timestamps();
            });
        }

        // Progress Main
        if (!Schema::hasTable('progress_main')) {
            Schema::create('progress_main', function (Blueprint $table) {
                $table->string('id_progress_main')->primary();
                $table->string('id_main');
                $table->string('id_progress');
                $table->string('id_login')->nullable();
                $table->integer('status_penyelesaian')->default(0);
                $table->foreign('id_main')->references('id_main')->on('main')->onDelete('cascade');
                $table->foreign('id_progress')->references('id_progress')->on('progress')->onDelete('cascade');
                $table->foreign('id_login')->references('id_login')->on('login')->onDelete('cascade');
                $table->timestamps();
            });
        }

        // Complete Play
        if (!Schema::hasTable('complete_play')) {
            Schema::create('complete_play', function (Blueprint $table) {
                $table->string('id_complete_play')->primary();
                $table->string('id_login');
                $table->string('id_level');
                $table->string('nama_player');
                $table->string('waktu_penyelesaian');
                $table->foreign('id_login')->references('id_login')->on('login')->onDelete('cascade');
                $table->foreign('id_level')->references('id_level')->on('level')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('player_level_history');
        Schema::dropIfExists('main_pause');
        Schema::dropIfExists('progress_main');
        Schema::dropIfExists('complete_play');
    }
};
