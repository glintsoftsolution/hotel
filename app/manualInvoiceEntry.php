<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class manualInvoiceEntry extends Model
{
    protected $fillable = [
        'id', 
        'category', 
        'invoice_no', 
        'invoice_amt',
        'paid_amt',
        'balance_amt',
        'supplier',
        'createdBy',
        'date',
        'note', 
    ];
    protected $casts = [
        'created_at' => 'datetime:Y-m-d',
    ];
}