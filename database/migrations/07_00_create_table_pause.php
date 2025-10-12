<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('pause')) {
            Schema::create('pause', function (Blueprint $table) {
                $table->id('id_pause');
                $table->timestamp('waktu_mulai_pause')->nullable();
                $table->timestamp('waktu_akhir_pause')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('pause');
    }
};
