<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class purchaseOrderRequest extends Model
{
    protected $fillable = [
        'id',
        'items',
        'requestedBy',
        'supplier',
        'PONumber',
        'date',
    ];

    protected $casts = [
        'items' => 'array',
        'date' => 'datetime:Y-m-d',
    ];
}
