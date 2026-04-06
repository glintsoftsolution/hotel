<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class purchaseOrderReceival extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function purchaseOrder(){

        return $this->belongsTo(PurchaseOrder::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    
    protected $fillable = [
        'id',
        'purchase_order_id',
        'product_id',
        'warehouse_stocked_item_id', 
        'store_id', 
        'supplier_id', 
        'orderedQuantity', 
        'approvedQuantity', 
        'receivedQuantity', 
        'oldStock', 
        'newStockInUnits', 
        'received_by',
        'CpricePack',
        'batchNumber',
        'expiryDate',
        'dept_id',
        'client'
    ];
}
