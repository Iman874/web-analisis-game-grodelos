<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pause extends Model
{
    protected $table = 'pause';
    protected $primaryKey = 'id_pause';
    protected $fillable = [
        'waktu_mulai_pause',
        'waktu_akhir_pause'
    ];

    public function mainPauses()
    {
        return $this->hasMany(main_pause::class, 'id_pause', 'id_pause');
    }
}
