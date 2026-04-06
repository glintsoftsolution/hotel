<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_infos', function (Blueprint $table) {
            $table->bigIncrements('id')->unique();
            $table->string('companyName')->unique();
            $table->string('bank_details')->nullable();
            $table->string('companyType')->nullable();
            $table->string('contact')->nullable();
            $table->string('email')->nullable();
            $table->string('fax')->nullable();
            $table->string('city')->nullable();
            $table->string('Location')->nullable();
            $table->string('achievements')->nullable();
            $table->string('social_media')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('companyName');
            $table->index('companyType');
            $table->index('contact');
            $table->index('email');
            $table->index('fax');
            $table->index('Location');
            $table->index('social_media');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_infos', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
}