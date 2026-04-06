<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequisitionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requisitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')
            ->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->foreignId('user_id')
            ->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->string('issueStoreName')->nullable();
            $table->string('requisitionNo')->unique()->nullable();
            $table->string('requisitionLine');
            $table->string('requstedBy');
            $table->string('isApproved');
            $table->string('type');
            $table->string('status');
            $table->string('supplier')->nullable();
            $table->string('receivedBy')->nullable();
            $table->string('requestedDate')->nullable();
            $table->string('receiveDate')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'requisitionNo']);
            // $table->unique(['store_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('requisitions');
    }
}
