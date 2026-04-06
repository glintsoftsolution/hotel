<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepositApplication extends Model
{
    use HasFactory;

    public function depositPayment()
    {
        return $this->belongsTo(\App\depositPayment::class, 'deposit_payment_id');
    }

    // Relationship to Checkin
    public function checkin()
    {
        return $this->belongsTo(Checkin::class, 'checkin_id');
    }
    protected $fillable = [
        'deposit_payment_id',
        'checkin_id',
        'amount_applied',
        'applied_to',
        'transaction_token',
        'applied_at',
        'created_by'
    ];

    protected $casts = [
        'applied_at' => 'datetime',
        'amount_applied' => 'decimal:2'
    ];
}
