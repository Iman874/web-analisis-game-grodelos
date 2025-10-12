<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class level extends Model
{
    protected $table = 'level';
    protected $primaryKey = 'id_level';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_level',
        'nama_level',
        'total_koin',
        'status_level'
    ];

    public function progresses()
    {
        return $this->hasMany(progress::class, 'fk_id_level', 'id_level');
    }

    public function playerLevelHistories()
    {
        return $this->hasMany(player_level_history::class, 'id_level', 'id_level');
    }

    public function completePlays()
    {
        return $this->hasMany(complete_play::class, 'id_level', 'id_level');
    }
}
