<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_requests', function (Blueprint $table) {
            $table->id();
            $table->text('items');
            $table->string('requestedBy');
            $table->string('supplier');
            $table->string('PONumber');
            $table->string('status')->nullable();
            $table->string('date');
            $table->string('note')->nullable();;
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
        Schema::dropIfExists('purchase_order_requests');
    }
}
