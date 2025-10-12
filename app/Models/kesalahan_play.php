<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kesalahan_play extends Model
{
    protected $table = 'kesalahan_play';
    protected $primaryKey = 'id_kesalahan';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_kesalahan',
        'id_progress',
        'tipe_kesalahan',
        'jumlah_kesalahan'
    ];
}
