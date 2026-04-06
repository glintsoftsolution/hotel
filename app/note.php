<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class note extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function user(){
        return $this->belongsTo(User::class);
    }
    
    protected $fillable = [
        'id', 
        'userID', 
        'userName', 
        'note', 
    ];

}
