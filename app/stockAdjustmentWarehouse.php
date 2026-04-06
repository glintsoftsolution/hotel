<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class stockAdjustmentWarehouse extends Model
{

    public function stockAdjustmentWarehouseDetail(){

        return $this->hasMany(StockAdjustmentWarehouseDetail::class, 'stock_adjustment_warehouses_id','id');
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
        'created_at' => 'datetime:Y-m-d',
    ];
}
