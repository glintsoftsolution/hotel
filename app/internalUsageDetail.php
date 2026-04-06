<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class internalUsageDetail extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function product(){

    return $this->belongsTo(Product::class);
    }

    public function internalUsage(){

        return $this->belongsTo(InternalUsage::class);
    }

    protected $fillable = [
        'id',
        'internal_usage_id',
        'product_id',
        'stocked_item_id',
        'name',
        'SpriceSingle', 
        'CpriceSingle', 
        'leastIssueQty',
        'oldStock',
        'newStock',
        'userName',
        'client',
        'returned',
        'store_id',
        'dept_id',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        // 'cart' => 'cart'
        // 'date' => 'datetime:Y-m-d',
        'dept_id' => 'integer'
    ];
}
