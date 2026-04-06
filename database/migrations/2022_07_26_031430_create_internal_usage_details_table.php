<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInternalUsageDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('internal_usage_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internal_usage_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id');
            $table->foreignId('stocked_item_id');
            $table->string('name');
            $table->string('SpriceSingle');
            $table->string('CpriceSingle');
            $table->string('leastIssueQty');
            $table->string('oldStock');
            $table->string('newStock');
            $table->string('userName');
            $table->string('client');
            $table->string('returned');
            $table->string('store_id');
            $table->string('dept_id');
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
        Schema::dropIfExists('internal_usage_details');
    }
}
