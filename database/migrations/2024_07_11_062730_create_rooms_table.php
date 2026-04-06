<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('roomName');
            $table->string('roomNumber')->unique();
            // $table->string('category');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('condition', ['free', 'occupied', 'reserved'])->default('free');    
            $table->unsignedBigInteger('room_type_id')->nullable();
            // $table->unsignedBigInteger('checkin_id')->nullable();        
            $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('cascade');
            // $table->foreign('checkin_id')->references('id')->on('checkins')->onDelete('cascade');   
            $table->foreignId('checkin_id')->nullable();    
            $table->string('createdBy');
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
        Schema::dropIfExists('rooms');
    }
}
