<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class progress_main extends Model
{
    protected $table = 'progress_main';
    protected $primaryKey = 'id_progress_main';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_progress_main',
        'id_progress',
        'id_main',
        'id_login',
        'status_penyelesaian'
    ];

    public function main()
    {
        return $this->belongsTo(main::class, 'id_main', 'id_main');
    }

    public function progress()
    {
        return $this->belongsTo(progress::class, 'id_progress', 'id_progress');
    }
}
