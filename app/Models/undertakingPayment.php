<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UndertakingPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'checkin_id',
        'original_payment_id',
        'original_amount',
        'amount_paid',
        'amount_remaining',
        'remaining_balance',
        'payment_method',
        'momo_number',
        'network_provider',
        'transaction_token',
        'notes',
        'status',
        'user_id',
        'createdBy',
        'service_places_id'
    ];

    protected $casts = [
        'original_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'amount_remaining' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function originalPayment()
    {
        return $this->belongsTo(Payment::class, 'original_payment_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}