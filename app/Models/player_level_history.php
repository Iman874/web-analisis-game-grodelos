<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class player_level_history extends Model
{
    protected $table = 'player_level_history';
    protected $primaryKey = 'id_history';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_history',
        'fk_id_level',
        'fk_nama_player'
    ];

    public function level()
    {
        return $this->belongsTo(level::class, 'fk_id_level', 'id_level');
    }

    public function player()
    {
        return $this->belongsTo(player::class, 'fk_nama_player', 'id_player');
    }
}
