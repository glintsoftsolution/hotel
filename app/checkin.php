<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class checkin extends Model
{

    use SoftDeletes;
    use Notifiable;

    // Checkin.php
public function room()
{
    return $this->belongsTo(Room::class, 'room_id');
}

public function payments()
{
    return $this->hasMany(Payment::class, 'checkin_id');
}

// App\Checkin.php
public function orders()
{
    return $this->hasMany(Order::class, 'checkin_id');
}

public function depositPayment()
{
    return $this->hasMany(DepositPayment::class, 'checkin_id');
}

    protected $fillable = [
        'name',
        'gender',
        'contact',
        'duration',
        'customer',
        'arrival_date',
        'departure_date',
        'new_departure_date',
        'actual_checkout_date',
        'extended_days',
        'room_id',
        'hasMealPlan',
        'meal',
        'paid',
        'checkedOut',
        'discount',
        'undertaking',
        'comment',
        'extend',
        'group_identifier',
        'user_id'
    ];

    protected $casts = [
        'arrival_date' => 'date',
        'departure_date' => 'date',
        'duration' => 'integer',
        'extended_days' => 'integer',
    ];
}
