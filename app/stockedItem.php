<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class stockedItem extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'id',
        'store_id',
        'product_id',
        'initial_stock',
        'stock',
        'userName',
        'client',
        'dept_id',
        'created_at',
        'updated_at'
    ];

    // protected $casts = [
    //     'dept_id' => 'integer',
    // ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function requisitionDetail()
    {
        return $this->hasMany(RequisitionDetail::class);
    }
}
