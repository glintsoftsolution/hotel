<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class product extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function orderDetail()
    {
        return $this->hasMany(OrderDetail::class, 'product_id', 'id');
    }

    public function stockAdjustmentDetail()
    {
        return $this->hasMany(StockAdjustmentDetail::class, 'product_id', 'id');
    } 

    public function stockAdjustmentWarehouseDetail()
    {
        return $this->hasMany(StockAdjustmentWarehouseDetail::class, 'product_id', 'id');
    }   

    public function purchaseOrderDetail()
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'product_id', 'id');
    }
    
    public function purchaseOrderReceival()
    {
        return $this->hasMany(PurchaseOrderReceival::class, 'product_id', 'id');
    }

    public function internalUsageDetail()
    {
        return $this->hasMany(InternalUsageDetail::class, 'product_id', 'id');
    }

    public function stockedItems()
    {
        return $this->hasMany(StockedItem::class, 'product_id', 'id');
    }

    public function warehouseStockedItems()
    {
        return $this->hasMany(WarehouseStockedItems::class, 'product_id', 'id');
    }

    public function requisitionDetail()
    {
        return $this->hasMany(RequisitionDetail::class, 'product_id', 'id');
    }

    public function servicePlace()
    {
        return $this->belongsTo(ServicePlace::class);
    }

    // protected $dateFormat = 'U';
    protected $fillable = [
        'id',
        'service_places_id',
        'name',
        'type',
        'supplier',
        'category',
        'preparation',
        'CpricePack',
        'CpriceSingle',
        'SpricePack',
        'SpriceSingle',
        'presentation', 
        'salesPresentation',
        'qtyPerPresentation',
        'qtyPerSalesPresentation',
        // 'quantity', 
        'leastIssueQty',
        'stocked',
        'tempStock',
        'tempCost',
        'image',
        'available', 
        'miniStockLevel', 
        'createdBy', 
        'modified_by', 
        'batchNumber',
        'expire',
        'expiryDate',
        'sellingPriceEdit',
        'created_at',
        'updated_at',
        'date'
    ];

    protected $casts = [
        'miniStockLevel' => 'integer',
        'stocked' => 'integer',
        'expire' => 'integer',
        // 'allowEdit' => 'integer',
        // 'expiryDate' => 'datetime:d-m-Y',
        'date' => 'datetime:Y-m-d',
        // 'deleted_at' => 'datetime:Y-m-d',
    ];
}
