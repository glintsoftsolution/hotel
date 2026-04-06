<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderApprovalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id');
            $table->foreignId('stocked_item_id')->nullable();
            $table->foreignId('warehouse_stocked_item_id')->nullable();
            $table->foreignId('store_id');
            $table->foreignId('supplier_id');
            $table->string('orderedQuantity');
            $table->string('approvedQuantity');
            $table->string('approved_by');
            // $table->text('approval_note')->nullable();
            $table->string('userName');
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
        Schema::table('purchase_order_approvals', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}