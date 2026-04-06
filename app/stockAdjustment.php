<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class stockAdjustment extends Model
{
    use Notifiable;

    public function stockAdjustmentDetail(){

        return $this->hasMany(StockAdjustmentDetail::class, 'stock_adjustments_id','id');
    }
    
    protected $fillable = [
        'id',
        'adjustmentsCode',
        'store_id',
        'reason',
        'comment',
        'adjustdBy',
        'isApproved'
    ];

    protected $casts = [
        'items' => 'array'
    ];
}