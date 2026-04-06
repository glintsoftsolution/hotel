<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateInternalUsagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('internal_usages', function (Blueprint $table) {
            $table->id();
            $table->string('usageNumber')->unique();
            // $table->foreign('productId')->references('id')->on('products');
            $table->text('items')->nullable();
            $table->string('givenBy');
            $table->string('usedBy');
            $table->string('isApproved');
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
        Schema::table('internal_usages', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}