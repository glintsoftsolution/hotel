<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class companyInfo extends Model
{
    use SoftDeletes;
    use Notifiable;

    protected $fillable = [
        'id', 
        'companyName', 
        'bank_details', 
        'companyType',
        'contact', 
        'email', 
        'fax', 
        'city', 
        'Location', 
        'achievements',
        'social_media'
    ];
}
