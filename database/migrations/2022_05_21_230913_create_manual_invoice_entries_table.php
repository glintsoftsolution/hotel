<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManualInvoiceEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manual_invoice_entries', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('invoice_no');
            $table->string('invoice_amt');
            $table->string('paid_amt');
            $table->string('balance_amt');
            $table->string('supplier');
            $table->string('createdBy');
            $table->string('date');
            $table->string('note')->nullable();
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
        Schema::dropIfExists('manual_invoice_entries');
    }
}
