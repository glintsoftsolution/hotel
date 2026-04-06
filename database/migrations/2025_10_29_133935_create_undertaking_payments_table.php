<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUndertakingPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('undertaking_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('checkin_id')->constrained()->onDelete('cascade');
            $table->foreignId('original_payment_id')->nullable()->constrained('payments')->onDelete('set null');
            $table->decimal('original_amount', 10, 2)->default(0);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->decimal('amount_remaining', 10, 2)->default(0);
            $table->decimal('remaining_balance', 10, 2)->default(0);
            $table->string('payment_method')->default('Cash');
            $table->string('momo_number')->nullable();
            $table->string('network_provider')->nullable();
            $table->string('transaction_token')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // pending, partial, completed
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('createdBy');
            $table->integer('service_places_id')->default(1);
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
        Schema::dropIfExists('undertaking_payments');
    }
}
