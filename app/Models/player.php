<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class player extends Model
{
    protected $table = 'player';
    protected $primaryKey = 'id_player';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_player',
        'nama_player',
        'jenis_kelamin',
        'instansi_sekolah'
    ];

    public function logins()
    {
        return $this->hasMany(login::class, 'id_player', 'id_player');
    }

    public function playerLevelHistories()
    {
        return $this->hasMany(player_level_history::class, 'id_player', 'id_player');
    }
}
