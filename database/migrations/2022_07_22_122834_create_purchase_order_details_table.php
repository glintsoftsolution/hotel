<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreatePurchaseOrderDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('purchase_orders')->onDelete('cascade');
            $table->foreignId('product_id');
            $table->foreignId('stocked_item_id')->nullable();
            $table->foreignId('warehouse_stocked_item_id')->nullable();
            $table->foreignId('store_id');
            $table->foreignId('supplier_id');
            $table->string('quantity');
            $table->string('oldStock');
            // $table->string('CpricePack');
            // $table->string('newStock');
            // $table->string('batchNumber')->nullable();
            // $table->string('expiryDate')->nullable();
            $table->string('dept_id');
            $table->string('userName')->nullable();
            $table->string('client')->nullable();
            $table->timestamp('date')->default(DB::raw('CURRENT_TIMESTAMP'));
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
        Schema::table('purchase_order_details', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
