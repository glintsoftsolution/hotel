<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_returns', function (Blueprint $table) {
            $table->id();
            $table->string('itemName')->unique();
            $table->string('orderCode')->unique();
            $table->string('orderedQuantity');
            $table->string('approvedQuantity');
            $table->string('receivedQuantity');
            $table->string('returnQuantity');
            $table->string('proformaInvoiceNo')->nullable();
            $table->string('orderedBy');
            $table->string('approvedBy');
            $table->string('receivedBy');
            $table->string('returnBy');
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
        Schema::table('purchase_order_returns', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}