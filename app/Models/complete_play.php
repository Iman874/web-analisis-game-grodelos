<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class complete_play extends Model
{
    protected $table = 'complete_play';
    protected $primaryKey = 'id_complete_play';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_complete_play',
        'id_level',
        'id_login',
        'nama_player',
        'waktu_penyelesaian'
    ];

    public function login()
    {
        return $this->belongsTo(login::class, 'id_login', 'id_login');
    }

    public function level()
    {
        return $this->belongsTo(level::class, 'id_level', 'id_level');
    }
}
