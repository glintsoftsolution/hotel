<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateProductPricingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_pricing_details', function (Blueprint $table) {
            $table->id()->unique();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_pricing_id')->constrained()->onDelete('cascade');
            $table->string('oldPrice');
            $table->string('newPrice');
            $table->string('dept_id');
            $table->string('userName');
            $table->string('client');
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
        Schema::table('product_pricing_details', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
