<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class requisitionIssue extends Model
{
    
    protected $fillable = [
        'requisition_id',
        'requisition_detail_id',
        // 'stocked_item_id',
        // 'warehouse_stocked_item_id',
        'issued_by',
        'quantity_issued',
        'requester_stock',
        'issuer_stock',
        'issuer_remaining_stock',
        'requester_current_stock',
        'issue_date',
        'issue_note',
    ];

    public function requisition()
    {
        return $this->belongsTo(Requisition::class);
    }

    public function requisitionDetail()
    {
        return $this->belongsTo(RequisitionDetail::class);
    }
    
    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
