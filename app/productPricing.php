<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class productPricing extends Model
{
    use SoftDeletes;
    use Notifiable;
    
    protected $fillable = [
        'id',
        'items',
        'updatedBy',
        'isApproved',
        'createdBy',
        'date'
    ];

    protected $casts = [
        'items' => 'array',
        'date' => 'datetime:Y-m-d',
    ];
}