<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class purchaseOrderApproval extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function purchaseOrder()
    {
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
        'orderedQuantity',
        'approvedQuantity',
        'approved_by',
        // 'approval_note',
        'userName',
    ];
}

