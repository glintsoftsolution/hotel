<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id()->unique();
            $table->foreignId('service_places_id');
            $table->string('name')->unique();
            // $table->string('type');
            $table->string('supplier')->nullable();
            $table->string('category')->nullable();
            $table->string('preparation')->nullable();
            $table->string('CpricePack')->nullable();
            $table->string('CpriceSingle')->nullable();
            $table->string('SpricePack')->nullable();
            $table->string('SpriceSingle')->nullable();
            $table->string('presentation')->nullable();
            $table->string('salesPresentation')->nullable();
            $table->string('qtyPerPresentation')->nullable();
            $table->string('qtyPerSalesPresentation')->nullable();
            // $table->string('quantity')->nullable();
            $table->string('leastIssueQty')->nullable();
            $table->string('stocked');
            $table->string('tempStock')->nullable();
            $table->string('tempCost')->nullable();
            $table->string('image')->nullable();
            $table->string('available')->nullable();
            $table->string('miniStockLevel');
            $table->string('createdBy');
            $table->string('modified_by')->nullable();
            $table->string('batchNumber')->nullable();
            $table->boolean('expire');
            $table->string('expiryDate')->nullable();
            $table->boolean('sellingPriceEdit')->nullable();
            $table->string('barCode')->unique()->nullable();
            $table->timestamp('date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->softDeletes();
            $table->timestamps();

            
            // Adding indexes
            $table->index('name');
            $table->index('category');
            $table->index('supplier');
            $table->index('createdBy');
            $table->index('batchNumber');
            $table->index('expiryDate');
            $table->index('miniStockLevel');
            $table->index('leastIssueQty');
            $table->index('CpricePack');
            $table->index('CpriceSingle');
            $table->index('SpriceSingle');
            $table->index('SpricePack');
            $table->index('presentation');
            $table->index('salesPresentation');
            $table->index('qtyPerPresentation');
            $table->index('qtyPerSalesPresentation');
            $table->index('image');
            // $table->index('quantity');
            $table->index('tempCost');
            $table->index('expire');
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}
