<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockAdjustmentWarehouseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_adjustment_warehouse_details', function (Blueprint $table) {
                $table->id()->unique();
                $table->string('product_id');
                $table->string('stock_adjustment_warehouses_id');
                $table->string('oldStock');
                $table->string('newStock');
                $table->string('dept_id');
                $table->string('store_id');
                $table->string('userName');
                $table->string('client');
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
        Schema::dropIfExists('stock_adjustment_warehouse_details');
    }
}
