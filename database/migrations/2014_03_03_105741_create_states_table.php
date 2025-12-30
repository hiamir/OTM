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
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('state_type_id');
            $table->string('name');
            $table->string('state_code',45);
            $table->string('latitude',45);
            $table->string('longitude',45);
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('country_id','states_fk0')->on('countries')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('state_type_id','states_fk1')->on('state_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('states', function (Blueprint $table) {
            $table->dropForeign('states_fk0');
            $table->dropForeign('states_fk1');
        });
        Schema::dropIfExists('states');
    }
};
