<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class storeUser extends Model
{

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    protected $fillable = [
        'store_id', 
        'user_id', 
        'role',
        'createdBy'];
}
