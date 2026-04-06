<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class supplier extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function purchaseOrder()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function purchaseOrderDetail()
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'supplier', 'id');
    }


    protected $fillable = [
        'description', 
        'phone',
        'address',
        'country',
        'email',
        'type', 
        'status', 
        'createdBy',
        'created_at',
        'updated_at',
    ];
}
