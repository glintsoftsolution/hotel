<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
// use Illuminate\Database\Eloquent\SoftDeletes;

class undertaking extends Model
{
    // use SoftDeletes;
    use Notifiable; 
    
    public function admitCorpse()
    {
        return $this->belongsTo(AdmitCorpse::class, 'admit_corpses_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    protected $fillable = [
        'id', 
        'admit_corpses_id', 
        'installment_number', 
        'total_amount', 
        'approved_amount', 
        'amount_paid', 
        'remaining_balance', 
        'notes', 
        'status',
        'user_id',
        'createdBy',
        'date' 
    ];
}
