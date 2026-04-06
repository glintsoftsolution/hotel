<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class purchaseOrderDetail extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function supplier(){
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function product(){

    return $this->belongsTo(Product::class);
    }

    public function purchaseOrder(){

    return $this->belongsTo(PurchaseOrder::class);
    }

    protected $fillable = [
        'id', 
        'purchase_order_id',
        'product_id',
        'stocked_item_id',
        'warehouse_stocked_item_id',
        'store_id',
        'supplier_id',
        'quantity',
        // 'CpricePack',
        'oldStock',
        // 'newStock',
        // 'batchNumber',
        // 'expiryDate',
        'dept_id',
        'userName',
        'client',
    ];

    protected $casts = [
        'date' => 'datetime:Y-m-d',
    ];
}
