<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class compartment extends Model
{
    protected $fillable = [
        'id', 
        'admit_corpses_id',
        'com_number', 
        'category', 
        'condition', 
        'status', 
        'release_date', 
        'createdBy', 
    ];

    protected $casts = [
        'release_date' => 'datetime:Y-m-d',
    ];

}
