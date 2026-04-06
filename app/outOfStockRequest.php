<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class outOfStockRequest extends Model
{
        use SoftDeletes;
        use Notifiable;
    
    protected $fillable = [
        'id',
        'items',
        'updatedBy',
        'isApproved',
        'createdBy',
        'customer',
        'cellNo',
        'followUpDate',
        'status',
        'date'
    ];

    protected $casts = [
        'items' => 'array',
        'date' => 'datetime:Y-m-d',
    ];
}
