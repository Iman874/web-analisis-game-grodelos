<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('kesalahan_play')) {
            Schema::create('kesalahan_play', function (Blueprint $table) {
                $table->string('id_kesalahan')->primary();
                $table->string('id_progress');
                $table->string('tipe_kesalahan');
                $table->integer('jumlah_kesalahan');
                $table->foreign('id_progress')->references('id_progress')->on('progress')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('kesalahan_play');
    }
};
