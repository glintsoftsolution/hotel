<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class store extends Model
{
    use SoftDeletes;
    use Notifiable;
    
    protected $fillable = [
        'id', 
        'storeName', 
        'storeCode',
        'function',
        'service_places_id',
        'createdBy',
        'status',
    ];

    public function purchaseOrder()
    {
        return $this->hasMany(PurchaseOrder::class); // Replace PurchaseOrder with the correct model name
    }

    public function stockedItems()
    {
        return $this->hasMany(StockedItem::class, 'store_id', 'id');
    }

    public function warehouseStockedItems()
    {
        return $this->hasMany(WarehouseStockedItems::class, 'store_id', 'id');
    }

    public function storeUsers()
    {
        return $this->hasMany(StoreUser::class, 'store_id', 'id');
    }

    public function multiStoreMappings()
    {
        return $this->hasMany(MultiStoreMapping::class, 'store_id', 'id');
    }

    public function servicePlace()
    {
        return $this->hasMany(ServicePlace::class);
    }

    // public function purchaseOrders()
    // {
    //     return $this->hasMany(PurchaseOrder::class);
    // }

    public function requisition()
    {
        return $this->hasMany(Requisition::class);
    }

    public function requisitionDetail()
    {
        return $this->hasMany(RequisitionDetail::class);
    }

    public function stockAdjustmentDetail()
    {
        return $this->hasMany(StockAdjustmentDetail::class);
    }

    public function order()
    {
        return $this->hasMany(Order::class);
    }
}


