<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class productPricingDetail extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function product(){

    return $this->belongsTo(Product::class);
    }

    protected $fillable = [
        'id', 
        'product_id',
        'product_pricing_id',
        // 'oldCost',
        // 'newCost',
        'oldPrice',
        'newPrice',
        'dept_id',
        'userName',
        'client',
        'created_at'
    ];

    protected $casts = [
        'date' => 'datetime:Y-m-d',
    ];
}
