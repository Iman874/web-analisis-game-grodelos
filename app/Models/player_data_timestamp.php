<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class player_data_timestamp extends Model
{
    protected $table = 'player_data_timestamp';
    protected $fillable = ['id_player', 'last_uploaded_at'];
}
