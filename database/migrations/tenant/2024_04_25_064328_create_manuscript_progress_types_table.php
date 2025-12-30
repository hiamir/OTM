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
        Schema::create('manuscript_progress_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manuscript_progress_type_category_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('manuscript_progress_type_category_id','manuscript_progress_types_fk0')->on('manuscript_progress_type_categories')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('manuscript_progress_types', function (Blueprint $table)
        {
            $table->dropForeign('manuscript_progress_types_fk0');
        });

        Schema::dropIfExists('manuscript_progress_types');
    }
};
