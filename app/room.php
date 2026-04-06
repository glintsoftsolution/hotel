<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class room extends Model
{
    // app/Models/Room.php
    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

     public function checkin()
    {
        return $this->hasOne(Checkin::class, 'room_id');
    }

     protected $fillable = [
        'roomName',
        'roomNumber',
        'category',
        'status',
        'condition',
        'checkin_id',
        'room_type_id',
        'createdBy',
    ];
}
