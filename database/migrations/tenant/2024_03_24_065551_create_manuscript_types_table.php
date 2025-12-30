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
        Schema::create('manuscript_types', function (Blueprint $table) {
            $table->id();
            $table->string('name',45);
            $table->string('prefix',20);
            $table->text('description');
            $table->boolean('is_abstract')->default(false)->nullable();
            $table->string('heroicon');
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
        Schema::dropIfExists('manuscript_types');
    }
};
