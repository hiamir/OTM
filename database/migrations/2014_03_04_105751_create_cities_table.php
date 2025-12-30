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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name',65);
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('state_id');
            $table->string('latitude',45);
            $table->string('longitude',45);
            $table->string('wikiDataId',45);
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('country_id','cities_fk0')->on('countries')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_id','cities_fk1')->on('states')->references('id')->onUpdate('cascade')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropForeign('cities_fk0');
            $table->dropForeign('cities_fk1');
        });
        Schema::dropIfExists('cities');
    }
};
