<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PatientServiceCharge extends Model
{
    protected $fillable = [
        'admit_corpses_id', 
        'mortuary_services_id', 
        'charges',
    ];

    public function admitCorpse()
    {
        return $this->belongsTo(AdmitCorpse::class, 'admit_corpses_id', 'id');
    }

    public function mortuaryService()
    {
        return $this->belongsTo(MortuaryService::class, 'mortuary_services_id', 'id');
    }
}
