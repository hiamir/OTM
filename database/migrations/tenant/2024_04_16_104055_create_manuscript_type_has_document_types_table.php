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
        Schema::create('manuscript_type_has_document_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manuscript_type_id');
            $table->unsignedBigInteger('document_type_id');
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('manuscript_type_id','manuscript_type_has_document_types_fk0')->on('manuscript_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('document_type_id','manuscript_type_has_document_types_fk1')->on('document_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('manuscript_type_has_document_types', function (Blueprint $table) {
            $table->dropForeign('manuscript_type_has_document_types_fk0');
            $table->dropForeign('manuscript_type_has_document_types_fk1');
        });
        Schema::dropIfExists('manuscript_type_has_document_types');
    }
};
