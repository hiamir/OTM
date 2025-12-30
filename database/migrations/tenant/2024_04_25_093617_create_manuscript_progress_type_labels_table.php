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
        Schema::create('manuscript_progress_type_labels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manuscript_progress_type_id');
            $table->foreignUlid('role_id')->constrained('roles')->onDelete('cascade');
            $table->string('name');
//          FOREIGN KEYS
            $table->foreign('manuscript_progress_type_id','manuscript_progress_type_labels_fk0')->on('manuscript_progress_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::table('manuscript_progress_type_labels', function (Blueprint $table)
        {
            $table->dropForeign('manuscript_progress_type_labels_fk0');
        });
        Schema::dropIfExists('manuscript_progress_type_labels');
    }
};
