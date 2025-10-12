<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class main_pause extends Model
{
    protected $table = 'main_pause';
    protected $primaryKey = 'id_main_pause';
    protected $fillable = [
        'id_main',
        'id_pause'
    ];

    public function main()
    {
        return $this->belongsTo(main::class, 'id_main', 'id_main');
    }

    public function pause()
    {
        return $this->belongsTo(pause::class, 'id_pause', 'id_pause');
    }
}
