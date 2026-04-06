<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class depositPayment extends Model
{
    use SoftDeletes;
    use Notifiable;

     // Define the user relationship
     public function user()
     {
         return $this->belongsTo(User::class, 'user_id', 'id'); // Adjust column names if necessary
     }

     public function depositApplications()
    {
        return $this->hasMany(DepositApplication::class, 'deposit_payment_id');
    }

    // Relationship to Checkin
    public function checkin()
    {
        return $this->belongsTo(Checkin::class, 'checkin_id');
    }
    
    protected $fillable = [
        'checkin_id',
        'total_amount',
        'payment_method',
        'comment',
        'reference',
        'createdBy',
        'user_id',
        'payment_date'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'payment_date' => 'datetime'
    ];

}

