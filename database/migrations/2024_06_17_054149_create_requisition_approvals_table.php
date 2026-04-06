<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequisitionApprovalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requisition_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requisition_id')->constrained()->onDelete('cascade');
            $table->foreignId('requisition_detail_id')->constrained()->onDelete('cascade');
            $table->string('requestedQuantity');
            $table->string('approved_by');
            $table->boolean('isApproved')->default(1);
            $table->string('approvedQuantity');
            $table->timestamp('date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->text('approval_note')->nullable();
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
        Schema::dropIfExists('requisition_approvals');
    }
}
