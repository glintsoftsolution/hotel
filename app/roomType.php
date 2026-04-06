<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class roomType extends Model
{
    protected $fillable = [
        'name',
        // 'charges',
        'breakfast_charge',
        'half_board_charge',
        'full_board_charge',
        'none',
        'createdBy'
    ];
}
