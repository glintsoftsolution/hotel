<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClosingBalancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('closing_balances', function (Blueprint $table) {
            $table->id()->uniqid();
            $table->string('PMethod');
            $table->string('closingDate');
            $table->string('totalSales');
            $table->string('amtReceived');
            $table->string('balance');
            $table->string('cashier');
            $table->string('date');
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
        Schema::table('closing_balances', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
