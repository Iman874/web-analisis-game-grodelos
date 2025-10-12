<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('progress')) {
            Schema::create('progress', function (Blueprint $table) {
                $table->string('id_progress')->primary();
                $table->string('fk_id_level')->default('');
                $table->string('nama_progress');
                $table->integer('jumlah_hadiah_koin');
                $table->boolean('is_main')->default(false);
                $table->foreign('fk_id_level')->references('id_level')->on('level')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('progress');
    }
};
