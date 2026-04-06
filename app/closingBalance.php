<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class closingBalance extends Model
{
    use SoftDeletes;
    use Notifiable;
    
    protected $fillable = [
        'id', 
        'PMethod', 
        'closingDate', 
        'totalSales', 
        'amtReceived', 
        'balance', 
        'cashier', 
        'date',
        'created_at', 
    ];

    protected $casts = [
        // 'miniStockLevel' => 'double',
        'balance' => 'integer',
        'date' => 'datetime:Y-m-d',
    ];
}

