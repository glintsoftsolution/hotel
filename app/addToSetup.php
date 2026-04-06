<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class addToSetup extends Model
{
    protected $fillable = [
        'setup',
        'type',
        'futureDate',
        'days',
        'status', 
        'createdBy'
    ];

    protected $casts = [
        'status' => 'integer',
        'days' => 'integer',
    ];
}
