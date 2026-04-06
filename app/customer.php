<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class customer extends Model
{
    
    protected $fillable = ['name', 'contact', 'address', 'status'];
}
