<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class login extends Model
{
    protected $table = 'login';
    protected $primaryKey = 'id_login';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_login',
        'id_player',
        'tanggal_login'
    ];

    public function player()
    {
        return $this->belongsTo(player::class, 'id_player', 'id_player');
    }

    public function completePlays()
    {
        return $this->hasMany(complete_play::class, 'id_login', 'id_login');
    }
}
