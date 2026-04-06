<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class loginLog extends Model
{
    protected $fillable = [
        'id', 
        'user_id', 
        'time',
        'status'
    ];
}
