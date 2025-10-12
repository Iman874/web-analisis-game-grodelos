<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('main')) {
            Schema::create('main', function (Blueprint $table) {
                $table->string('id_main')->primary();
                $table->timestamp('waktu_mulai')->nullable();
                $table->timestamp('waktu_berakhir')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('main');
    }
};
