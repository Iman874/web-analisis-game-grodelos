<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class user_history_login extends Model
{
    protected $table = 'user_history_login';
    protected $fillable = ['user_id', 'login_at', 'ip_address'];
}
