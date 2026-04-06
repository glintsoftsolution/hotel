<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class itemType extends Model
{
    use SoftDeletes;
    use Notifiable;

    protected $fillable = [
        'id', 
        'name', 
        'description', 
        'createdBy', 
    ];
}
