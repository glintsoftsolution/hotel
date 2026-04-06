<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class accesslevel extends Model
{
    use SoftDeletes;
    use Notifiable;

    public function user(){

        return $this->belongsTo(User::class);
    }

    protected $fillable = [
        'id',
        'user_id', 
        'store_id', 
        'dashboard', 
        'startPOS',
        'wholesale',
        'account',
        'inventory',
        'findReceipt',
        'sms',
        'revenueSetting',
        'report',
        'posReport',
        'storeReport',
        'adminReport',
        'cashier',
        'settings',
        'product',
        'stockAdjustment',
        'tallyCard',
        'initialStock',
        'requisition',
        'requisitionApproval',
        'requisitionIssue',
        'requisitionReturn',
        'purchaseOrder',
        'purchaseOrderApproval',
        'purchaseOrderReceival',
        'depositPayments',
        'purchaseOrderReturn',
        'mainStore',
        'otherStore',
        'createStore',
        'productPricing',
        'markup',
        'storeUser',
        'inherit',
        'category',
        'preparation',
        'supplier',
        'hotel',
        'hotelReport',
        'frontDesk',
        'checkin',
        'checkout',
        'pool',
        'room',

        'payment',
        'refund',
        'discount',
        'underTaking',
        'createdBy'
    ];

    protected $casts = [
        'dashboard' => 'integer',
        'startPOS' => 'integer',
        'wholesale' => 'integer',
        'account' => 'integer',
        'inventory' => 'integer',
        'findReceipt' => 'integer',
        'sms' => 'integer',
        'revenueSetting' => 'integer',
        'report' => 'integer',
        'cashier' => 'integer',
        'settings' => 'integer',
        'product' => 'integer',
        'productPricing' => 'integer',
        'markup' => 'integer',
        'stockAdjustment' => 'integer',
        'tallyCard' => 'integer',
        'initialStock' => 'integer',
        'requisition' => 'integer',
        'requisitionApproval' => 'integer',
        'requisitionIssue' => 'integer',
        'purchaseOrder' => 'integer',
        'purchaseOrderApproval' => 'integer',
        'purchaseOrderReceival' => 'integer',
        'purchaseOrderReturn' => 'integer',
        'mainStore' => 'integer',
        'otherStore' => 'integer',
        'createStore' => 'integer',
        'storeUser' => 'integer',
        'inherit' => 'integer',
        'category' => 'integer',
        'preparation'=> 'integer',
        'supplier' => 'integer',
        'mortuary' => 'integer',
        'posReport' => 'integer',
        'storeReport' => 'integer',
        'adminReport' => 'integer',
        'mortuaryReport' => 'integer',
        'mortuarySetting' => 'integer',
        'compartment' => 'integer',
        'depositCorpse' => 'integer',
        'dischargeCorpse' => 'integer',
        'depositPayments' => 'integer',
        'payment' => 'integer',
        'refund' => 'integer',
        'discount' => 'integer',
        'underTaking' => 'integer',
        'hotel' => 'integer',
        'hotelReport' => 'integer',
        'frontDesk' => 'integer',
        'checkin' => 'integer',
        'checkout' => 'integer',
        'pool' => 'integer',
        'room' => 'integer',

    ];
}

