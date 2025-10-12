<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class progress extends Model
{
    protected $table = 'progress';
    protected $primaryKey = 'id_progress';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_progress',
        'fk_id_level',
        'nama_progress',
        'jumlah_hadiah_koin',
        'is_main'
    ];

    public function level()
    {
        return $this->belongsTo(level::class, 'fk_id_level', 'id_level');
    }

    public function kesalahanPlays()
    {
        return $this->hasMany(kesalahan_play::class, 'id_progress', 'id_progress');
    }

    public function progressMains()
    {
        return $this->hasMany(progress_main::class, 'id_progress', 'id_progress');
    }
}
