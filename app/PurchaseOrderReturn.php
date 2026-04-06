<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class PurchaseOrderReturn extends Model
{
    use SoftDeletes;
    use Notifiable;
    
    protected $fillable = [
        'id',
        'itemName',
        'orderCode',
        'orderedQuantity', 
        'approvedQuantity', 
        'receivedQuantity', 
        'returnQuantity', 
        'proformaInvoiceNo', 
        'orderedBy',
        'approvedBy',
        'receivedBy',
        'returnBy'
    ];
}            
           