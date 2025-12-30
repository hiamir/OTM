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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('iso2',45);
            $table->string('iso3',45);
            $table->integer('numeric_code');
            $table->string('phone_code',45);
            $table->string('capital',45)->nullable();
            $table->string('currency',45);
            $table->string('currency_name',45);
            $table->string('currency_symbol',45);
            $table->string('tid',45);
            $table->string('native',65);
            $table->string('region',45)->nullable();
            $table->string('subregion',45)->nullable();
            $table->json('timezones');
            $table->json('translations');
            $table->string('latitude',45);
            $table->string('longitude',45);
            $table->json('emoji');
            $table->string('emojiU',45);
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
        Schema::dropIfExists('countries');
    }
};
