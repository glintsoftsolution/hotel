<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class userRole extends Model
{
    protected $fillable = [
        'id', 'userRole', 'status', 'createdBy'
    ];
}
