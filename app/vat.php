<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class vat extends Model
{
    protected $fillable = [
        'id', 
        'amount', 
        'status',
        'createdBy',
    ];

    protected $casts = [
        'amount' => 'double',
    ];
}


