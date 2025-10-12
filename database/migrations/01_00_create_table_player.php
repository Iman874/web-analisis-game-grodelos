<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('player')) {
            Schema::create('player', function (Blueprint $table) {
                $table->string('id_player')->primary();
                $table->string('nama_player');
                $table->string('jenis_kelamin');
                $table->string('instansi_sekolah')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('player');
    }
};
