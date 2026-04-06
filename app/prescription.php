<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class prescription extends Model
{

    public function admitCorpse()
    {
        return $this->belongsTo(AdmitCorpse::class, 'admit_corpses_id', 'id');
    }

    protected $fillable = [
        'admit_corpses_id',
        'product_id',
        'stocked_item_id',
        'name',
        // 'stocked',
        'SpriceSingle',
        'CpriceSingle',
        'leastIssueQty',
        'oldStock',
        'newStock',
        'userName',
        'client',
        'returned',
        'store_id',
        'dept_id',
        // 'type',
        // 'category',
        // 'presentation'
    ];
}
