<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccesslevelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accesslevels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->nullable();
            $table->foreignId('user_id')
            ->constrained('users')
            ->onDelete('cascade');
            $table->integer('dashboard');
            $table->integer('startPOS');
            $table->integer('wholesale');
            $table->integer('account');
            $table->integer('inventory');
            $table->integer('findReceipt');
            $table->integer('sms');
            $table->integer('report');
            $table->integer('posReport');
            $table->integer('storeReport');
            $table->integer('adminReport');
            $table->integer('settings');
            $table->integer('cashier');
            $table->integer('product');
            $table->integer('productPricing');
            $table->integer('stockAdjustment');
            $table->integer('tallyCard');
            $table->integer('storeUser');
            $table->integer('revenueSetting');
            $table->integer('createStore');
            $table->integer('initialStock');
            $table->integer('requisition');
            $table->integer('requisitionApproval');
            $table->integer('requisitionIssue');
            $table->integer('requisitionReturn')->nullable();
            $table->integer('purchaseOrder');
            $table->integer('purchaseOrderApproval');
            $table->integer('purchaseOrderReceival');
            $table->integer('purchaseOrderReturn')->nullable();
            $table->integer('mainStore');
            $table->integer('otherStore');
            $table->integer('inherit');
            $table->integer('category');
            $table->integer('preparation');
            $table->integer('supplier');

            $table->integer('hotel');
            $table->integer('hotelReport');
            $table->integer('frontDesk');
            $table->integer('checkin');
            $table->integer('checkout');
            $table->integer('pool');
            $table->integer('room');

            $table->integer('payment');
            $table->integer('depositPayments');
            $table->integer('refund');
            $table->integer('discount');
            $table->integer('underTaking');
            $table->integer('markup');
            $table->string('createdBy');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accesslevels', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}