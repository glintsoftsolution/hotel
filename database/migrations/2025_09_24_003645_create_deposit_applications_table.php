<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepositApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deposit_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deposit_payment_id')->constrained()->onDelete('cascade');
            $table->foreignId('checkin_id')->constrained()->onDelete('cascade');
            $table->decimal('amount_applied', 10, 2);
            $table->string('transaction_token');
            $table->string('applied_to');
            $table->string('created_by');
            $table->timestamp('applied_at');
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
        Schema::dropIfExists('deposit_applications');
    }
}
