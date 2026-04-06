<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id');
            $table->foreignId('supplier_id');
            $table->string('poNumber')->unique();
            $table->string('invoiceNo')->nullable();
            $table->string('isApproved');
            $table->string('selected')->nullable();
            $table->string('status');
            $table->string('vat')->nullable();
            $table->string('discount')->nullable();
            $table->string('note')->nullable();
            $table->string('paymentType')->nullable();
            $table->string('orderedBy');
            $table->string('orderDate');
            $table->string('approveDate')->nullable();
            $table->string('receiveDate')->nullable();
            $table->string('receivedBy')->nullable();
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
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}