<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class envChange extends Model
{
    protected $fillable = [
        'id',
        'userApiURL',
    ];
}
