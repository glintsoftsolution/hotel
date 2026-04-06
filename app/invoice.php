<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class invoice extends Model
{

    public function admitCorpse()
    {
        return $this->belongsTo(AdmitCorpse::class, 'admit_corpses_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected $fillable = [
        'admit_corpses_id',
        'total_charges',
        'discount',
        'undertaking',
        'total_deposits',
        'total_payments',
        'outstanding_balance',
        'status',
        'createdBy'
    ];

    protected $casts = [
        'total_deposits' => 'float',
        'total_charges' => 'float',
        'discount' => 'float',
        'undertaking' => 'float',
        'total_payments' => 'float',
        'outstanding_balance' => 'float',
    ];
    
}
