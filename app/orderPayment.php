<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class orderPayment extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function purchaseOrder(){

        return $this->belongsTo(PurchaseOrder::class);
    }

    protected $fillable = [
        'id',
        'paid_amount',
        'paymentType',
        'invoiceNo',
        'invoiceCount',
        'note',
        'paid_by',
        'date',
        'created_at',
        'updated_at',
    ];
}
