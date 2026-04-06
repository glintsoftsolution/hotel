<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class permission extends Model
{

    protected $fillable = [
        'id',
        'user_id',
        'read',
        'write',
        'modify',
        'delete',
        'createdBy'
    ];

    protected $casts = [
        'read' => 'integer',
        'write' => 'integer',
        'modify' => 'integer',
        'delete' => 'integer',
    ];
}
