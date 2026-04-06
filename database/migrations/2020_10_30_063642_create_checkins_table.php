<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCheckinsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('checkins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('gender');
            $table->string('contact');
            $table->integer('duration');
            $table->integer('extended_days')->nullable();
            $table->integer('customer')->nullable();
            $table->date('arrival_date');
            $table->date('departure_date');
            $table->date('new_departure_date')->nullable();
            $table->date('actual_checkout_date')->nullable();
            $table->string('new_meal_plan')->nullable();
            $table->string('room_id')->constrained()->onDelete('cascade');          
            $table->string('meal');
            $table->string('hasMealPlan');
            $table->boolean('paid');
            $table->string('checkedOut')->default('No');
            $table->boolean('discount')->default(false);
            $table->boolean('undertaking')->default(false);
            $table->text('comment')->nullable();
            $table->text('extend')->nullable();
            $table->string('group_identifier')->nullable();
            $table->string('user_id')->constrained()->onDelete('cascade');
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
        Schema::dropIfExists('checkins');
    }
}
