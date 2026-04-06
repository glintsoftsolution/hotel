<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUndertakingApprovedAmountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('undertaking_approved_amounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checkin_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2); // Amount of the deposit
            $table->string('user_id');
            $table->string('status');
            $table->string('approvedBy');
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
        Schema::dropIfExists('undertaking_approved_amounts');
    }
}
