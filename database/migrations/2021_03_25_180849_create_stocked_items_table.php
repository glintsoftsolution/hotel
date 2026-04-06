<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockedItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stocked_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')
            ->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->foreignId('product_id')
            ->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->integer('initial_stock');
            $table->integer('stock');
            $table->string('userName');
            $table->string('client');
            $table->integer('dept_id');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['store_id', 'product_id']);
            $table->index('store_id');
            $table->index('product_id');
        });
    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stocked_items', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}