<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class markup extends Model
{
    use SoftDeletes;
    use Notifiable;

    protected $fillable = [
        'id',
        'amount',
        'decPoint',
        'status', 
        'createdBy'
    ];
}


