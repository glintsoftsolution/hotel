<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes, Notifiable;

    protected $fillable = [
        'reference',
        'order_id',
        'checkin_id',
        'total_bill',
        'amount_paid',
        'duration',
        'outstanding_balance',
        'previous_payment',
        'hasPendingUndertaking',
        'payment_for',
        'room_amount',
        'order_amount',
        'user_id',
        'createdBy',
        'date',
        'group_identifier',
        'type',
        'service_places_id',
        'transaction_token'
    ];

    protected $casts = [
        'total_bill' => 'float',
        'amount_paid' => 'float',
        'duration' => 'integer',
        'previous_payment' => 'float',
        'previous_balance' => 'float',
        'date' => 'datetime:Y-m-d',
    ];

    public function setServicePlacesIdAttribute($value)
    {
        $this->attributes['service_places_id'] = $value;
    }

    public function getServicePlacesIdAttribute()
    {
        return $this->attributes['service_places_id'];
    }
}
