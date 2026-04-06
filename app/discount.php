<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class discount extends Model
{
    use SoftDeletes;
    use Notifiable;
     
    protected $fillable = [
        'id', 
        'admit_corpses_id', 
        'reference', 
        'amount', 
        'user_id', 
        'createdBy', 
    ];

    protected $casts = [
        // 'items' => 'array',
        // 'cartTotal' => 'double',
        'amount' => 'integer',
        'date' => 'datetime:Y-m-d',
    ];
}
