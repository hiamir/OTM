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
        Schema::create('manuscript_abstract_sub_headings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manuscript_type_id');
            $table->unsignedBigInteger('manuscript_abstract_sub_heading_id');
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('manuscript_type_id','manuscript_abstract_sub_headings_fk0')->on('manuscript_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('manuscript_abstract_sub_heading_id','manuscript_abstract_sub_headings_fk1')->on('manuscript_abstract_sub_heading_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('manuscript_abstract_sub_headings', function (Blueprint $table) {
            $table->dropForeign('manuscript_abstract_sub_headings_fk0');
            $table->dropForeign('manuscript_abstract_sub_headings_fk0');
        });
        Schema::dropIfExists('manuscript_abstract_sub_headings');
    }
};
