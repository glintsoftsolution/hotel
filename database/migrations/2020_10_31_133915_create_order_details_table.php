<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateOrderDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
            ->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->foreignId('product_id');
            $table->foreignId('stocked_item_id');
            $table->string('name');
            $table->string('SpriceSingle');
            $table->string('CpriceSingle');
            $table->string('leastIssueQty');
            $table->string('oldStock');
            $table->string('newStock');
            $table->string('dept_id');
            $table->string('userName');
            $table->text('items')->nullable();
            $table->string('client');
            $table->string('returned');
            $table->string('store_id');
            $table->timestamp('date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->softDeletes();
            $table->timestamps();

             // Adding indexes
            $table->index('order_id');
            $table->index('product_id');
            $table->index('store_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}