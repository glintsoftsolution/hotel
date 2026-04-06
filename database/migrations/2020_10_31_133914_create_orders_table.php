<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->constrained()->onDelete('cascade');
            $table->string('store_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('checkin_id')->nullable();        
            $table->foreign('checkin_id')->references('id')->on('checkins')->onDelete('cascade');
            $table->foreignId('orderID')->nullable();
            $table->string('invoice')->unique()->nullable();
            $table->string('transaction_token')->unique();
            $table->decimal('discount', 10, 2)->nullable();
            $table->string('serviceCharge')->nullable();
            $table->string('PMethod');
            $table->decimal('cartTotal', 10, 2); 
            $table->decimal('amtTendered', 10, 2)->nullable(); 
            $table->decimal('change', 10, 2)->nullable();
            $table->decimal('totalCost', 10, 2); 
            $table->string('userName');
            $table->boolean('paid');
            $table->boolean('undertaking');
            $table->boolean('partPayment');
            $table->string('refund')->nullable();
            $table->string('customer');
            $table->string('momoNumber')->nullable();
            $table->string('networkProvider')->nullable();
            $table->string('barCode')->unique()->nullable();
            $table->timestamp('date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->softDeletes();
            $table->timestamps();

            // Adding indexes
            $table->index('user_id');
            $table->index('orderID');
            $table->index('store_id');
            $table->index('PMethod');
            $table->index('userName');
            $table->index('invoice');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
