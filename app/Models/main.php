<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class main extends Model
{
    protected $table = 'main';
    protected $primaryKey = 'id_main';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_main',
        'waktu_mulai',
        'waktu_berakhir'
    ];

    public function mainPauses()
    {
        return $this->hasMany(main_pause::class, 'id_main', 'id_main');
    }

    public function progressMains()
    {
        return $this->hasMany(progress_main::class, 'id_main', 'id_main');
    }
}
