<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('level')) {
            Schema::create('level', function (Blueprint $table) {
                $table->string('id_level')->primary();
                $table->string('nama_level');
                $table->integer('total_koin');
                $table->string('status_level');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('level');
    }
};
