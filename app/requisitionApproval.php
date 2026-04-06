<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class requisitionApproval extends Model
{
    protected $fillable = [
        'requisition_id',
        'requisition_detail_id',
        'approved_by',
        'isApproved',
        'requestedQuantity',
        'approvedQuantity',
        'approval_note',
    ];

    public function requisitionDetail()
    {
        return $this->belongsTo(RequisitionDetail::class);
    }
    
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
