<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class internalUsage extends Model
{
    public function internalUsageDetail(){

        return $this->hasMany(InternalUsageDetail::class, 'order_id', 'id');
    }

    use SoftDeletes;
    use Notifiable;
    
    protected $fillable = [
        'id',
        'usageNumber',
        'items',
        'givenBy',
        'usedBy',
        'isApproved',
        'date'
    ];

    protected $casts = [
        'items' => 'array',
        'date' => 'datetime:Y-m-d',
    ];
}
