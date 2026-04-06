<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class undertakingApprovedAmount extends Model
{
    protected $fillable = [
        'id', 
        'admit_corpses_id', 
        'status', 
        'amount', 
        'approvedBy', 
        'user_id', 
    ];
}

