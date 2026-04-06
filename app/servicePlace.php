<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class servicePlace extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function product()
    {
        return $this->hasMany(Product::class);
    }
    
    protected $fillable = [
        'id', 
        'item_types_id',
        'name', 
        'createdBy', 
    ];
}
