<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequisitionIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requisition_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisition_id')
            ->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->foreignId('requisition_detail_id')
            ->constrained()
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->string('issued_by');
            $table->integer('quantity_issued');
            $table->integer('requester_stock');
            $table->integer('issuer_stock');
            $table->integer('issuer_remaining_stock');
            $table->integer('requester_current_stock');
            $table->date('issue_date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->text('issue_note')->nullable();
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
        Schema::dropIfExists('requisition_issues');
    }
}
