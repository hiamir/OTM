<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->unsignedBigInteger('organization_type_id');
            $table->string('name');
            $table->string('abbreviation')->nullable();
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('state_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();

            $table->json('domains')->nullable();
            $table->json('web_pages')->nullable();
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('organization_type_id','organizations_fk0')->on('countries')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('country_id','organizations_fk1')->on('countries')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_id','organizations_fk2')->on('states')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('city_id','organizations_fk3')->on('cities')->references('id')->onUpdate('cascade')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropForeign('organizations_fk0');
            $table->dropForeign('organizations_fk1');
            $table->dropForeign('organizations_fk2');
            $table->dropForeign('organizations_fk3');
        });
        Schema::dropIfExists('organizations');
    }
};
