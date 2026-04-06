<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable();
            // $table->foreignId('checkin_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_places_id');
            $table->unsignedBigInteger('checkin_id')->nullable();        
            $table->foreign('checkin_id')->references('id')->on('checkins')->onDelete('cascade');
            $table->unsignedBigInteger('order_id')->nullable();        
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreignId('user_id');
            $table->decimal('total_bill', 10, 2);
            $table->decimal('amount_paid', 10, 2); 
            $table->integer('duration')->nullable(); 
            $table->decimal('outstanding_balance', 10, 2); 
            $table->string('payment_for');
            $table->decimal('room_amount', 10, 2); 
            $table->decimal('order_amount', 10, 2); 
            $table->decimal('previous_payment', 10, 2)->default(0);
            $table->string('createdBy');
            $table->string('type')->nullable();
            $table->string('transaction_token')->unique()->nullable();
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
        Schema::dropIfExists('payments');
    }
}
