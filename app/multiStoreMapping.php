<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class multiStoreMapping extends Model
{

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    protected $fillable = ['user_id', 'store_id', 'createdBy'];
}
