<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use \Askedio\SoftCascade\Traits\SoftCascadeTrait;

class order extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function orderDetails(){
        return $this->hasMany(OrderDetail::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function store(){
        return $this->belongsTo(Store::class);
    }

    public function checkin(){
        return $this->belongsTo(Checkin::class);
    }
    
    
    public function orderDetail(){

        return $this->hasMany(OrderDetail::class);
    }

    // public function user(){

    //     return $this->belongsTo(User::class);
    // }

    // public function store(){

    //     return $this->belongsTo(Store::class);
    // }

    // public function checkin(){

    //     return $this->belongsTo(Checkin::class);
    // }

    // protected $with = ['OrderDetail'];
    
    protected $fillable = [
        'id', 
        'user_id', 
        'checkin_id',
        'orderID', 
        'invoice', 
        'transaction_token', 
        'discount', 
        'serviceCharge', 
        'PMethod', 
        'cartTotal', 
        'amtTendered', 
        'change', 
        'totalCost', 
        'paid', 
        'userName', 
        'refund',
        'customer',
        'undertaking',
        'partPayment',
        'momoNumber',
        'networkProvider',
        'store_id',
        'date'
    ];

    protected $casts = [
        'items' => 'array',
        'cartTotal' => 'double',
        'totalCost' => 'double',
        'change' => 'double',
        // 'userId' => 'integer',
        'orderID' => 'integer',
        'amtTendered' => 'double',
        'date' => 'datetime:Y-m-d',
    ];

    /**
 * Mutator for wishlist_column
 * @param $value
 */
// public function setItemsAttribute($value)
// {
//     $this->attributes['items'] = serialize($value);
// }


// /**
//  * Accessor for wishlist_column
//  * @param $value
//  * @return mixed
//  */
// public function getItemsAttribute($value)
//     {
//         return unserialize($value);
//     }
}

