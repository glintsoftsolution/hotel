<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUndertakingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('undertakings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checkin_id')->constrained();
            $table->decimal('total_amount', 10, 2);
            $table->decimal('amount_paid', 10, 2)->nullable();
            $table->decimal('remaining_balance', 10, 2)->nullable();
            $table->date('date');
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
        Schema::dropIfExists('undertakings');
    }
}
