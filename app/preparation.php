<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class preparation extends Model
{
    use SoftDeletes;
    use Notifiable;

    protected $fillable = [
        'id',
        'name', 
        'type',
        'status', 
        'createdBy'
    ];

    // protected $casts = [
    //     'id' => 'integer',
    // ];
}
