<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('player_data_timestamp')) {
            Schema::create('player_data_timestamp', function (Blueprint $table) {
                $table->id();
                $table->string('id_player')->unique();
                $table->timestamp('last_uploaded_at');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('player_data_timestamp');
    }
};
