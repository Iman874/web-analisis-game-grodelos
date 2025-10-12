<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('login')) {
            Schema::create('login', function (Blueprint $table) {
                $table->string('id_login')->primary();
                $table->string('id_player');
                $table->timestamp('tanggal_login');
                $table->foreign('id_player')->references('id_player')->on('player')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('login');
    }
};
