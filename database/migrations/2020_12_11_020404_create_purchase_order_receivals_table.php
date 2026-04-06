<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderReceivalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_receivals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->string('product_id');
            $table->string('warehouse_stocked_item_id')->nullable();
            $table->string('stocked_item_id')->nullable();
            $table->string('store_id');
            $table->string('supplier_id');
            $table->string('orderedQuantity');
            $table->string('approvedQuantity');
            $table->string('receivedQuantity');
            $table->string('oldStock');
            $table->string('newStockInUnits');
            $table->string('received_by');
            $table->string('CpricePack');
            $table->string('batchNumber')->nullable();
            $table->string('expiryDate')->nullable();
            $table->string('dept_id');
            $table->string('client');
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
        Schema::table('purchase_order_receivals', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}