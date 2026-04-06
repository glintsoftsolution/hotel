<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutOfStockRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('out_of_stock_requests', function (Blueprint $table) {
            $table->id();
            $table->string('items');
            $table->string('updatedBy');
            $table->string('isApproved');
            $table->string('createdBy');
            $table->string('customer');
            $table->string('cellNo');
            $table->string('followUpDate');
            $table->string('status');
            $table->string('date');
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
        Schema::dropIfExists('out_of_stock_requests');
    }
}
