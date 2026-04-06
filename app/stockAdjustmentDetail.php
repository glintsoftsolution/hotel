<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class stockAdjustmentDetail extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function stockAdjustment(){

        return $this->belongsTo(stockAdjustment::class);
    } 

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    
    protected $fillable = [
        'id', 
        'product_id',
        'stock_adjustments_id',
        'oldStock',
        'newStock',
        'dept_id',
        'store_id',
        'userName',
        'client',
        'created_at'
    ];

    protected $casts = [
        'date' => 'datetime:Y-m-d',
        'dept_id' => 'integer'
    ];
}
