<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class requisitionDetail extends Model
{
    // use SoftDeletes;
    use Notifiable;

    public function requisition()
    {
        return $this->belongsTo(Requisition::class, 'requisition_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function requisitionApproval()
    {
        return $this->hasOne(RequisitionApproval::class);
    }

    public function requisitionIssue()
    {
        return $this->hasOne(RequisitionIssue::class);
    }

    public function stockedItem()
    {
        return $this->belongsTo(StockedItem::class, 'stocked_item_id', 'id');
    }

    public function warehouseStockedItems()
    {
        return $this->belongsTo(WarehouseStockedItems::class, 'warehouse_stocked_item_id', 'id');
    }

    protected $fillable = [
        'id',
        'requisition_id',
        'product_id',
        'warehouse_stocked_item_id',
        'stocked_item_id',
        'store_id',
        'warehouse_store_id',
        'oldStock',
        'quantity',
        'dept_id',
        'userName',
        'client',
        'date'
    ];
    protected $casts = [
        'dept_id' => 'integer'
    ];
}
