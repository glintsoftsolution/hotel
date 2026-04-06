<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class orderExpenses extends Model
{
    protected $fillable = [
        'id',
        'poNumber',
        'vat',
        'discount',
        'note',
        'created_at',
        'updated_at',
    ];
}

