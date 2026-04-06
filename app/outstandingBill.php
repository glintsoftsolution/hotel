<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class outstandingBill extends Model
{

    public function admitCorpse()
    {
        return $this->belongsTo(AdmitCorpse::class, 'admit_corpses_id', 'id');
    }
    
    protected $fillable = [
        'id', 
        'admit_corpses_id', 
        'amount', 
        'comment', 
        'createdBy', 
    ];
}
