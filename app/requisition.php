<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
// use Illuminate\Database\Eloquent\SoftDeletes;

class requisition extends Model
{
    // use SoftDeletes;
    use Notifiable;

    public function requisitionDetail(){

        return $this->hasMany(RequisitionDetail::class);
    } 

    public function requisitionApproval()
    {
        return $this->hasMany(RequisitionApproval::class);
    }

    protected $fillable = [
        'id',
        'store_id',
        'issueStoreName',
        'user_id',
        'requisitionNo',
        'requisitionLine',
        'requstedBy',
        'isApproved',
        'type',
        'status',
        'supplier',
        'receivedBy',
        'requestedDate',
        'receiveDate',
        'note'
    ];
}
