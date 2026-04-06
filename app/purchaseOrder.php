<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class purchaseOrder extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function orderPayment()
    {
        return $this->hasMany(OrderPayment::class);
    }

    // public function purchaseOrderDetail(){
    //     return $this->hasMany(PurchaseOrderDetail::class);
    // }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    
    public function purchaseOrderDetail()
    {
        return $this->hasMany(PurchaseOrderDetail::class); // Assuming a PurchaseOrder has many details
    }

    public function purchaseOrderApproval()
    {
        return $this->hasMany(PurchaseOrderApproval::class);
    }

    public function purchaseOrderReceival()
    {
        return $this->hasMany(PurchaseOrderReceival::class);
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class);
    }
    
    protected $fillable = [
        'id',
        'store_id',
        'supplier_id',
        'poNumber',
        'isApproved',
        'selected',
        'status',
        'vat',
        'discount',
        'note',
        'paymentType',
        'orderedBy',
        'orderDate',
        'approveDate',
        'receiveDate',
        'receivedBy',
        // 'date' the same as requested date
    ];

    protected $casts = [
        'otherCharges' => 'integer',
        'discount'  => 'integer',
        // 'date' => 'datetime:Y-m-d',
    ];
}
