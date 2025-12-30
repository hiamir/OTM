<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('manuscript_progress_schema_has_category_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manuscript_progress_schema_id');
            $table->unsignedBigInteger('manuscript_progress_type_category_group_id');
            $table->integer('order');
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('manuscript_progress_schema_id','manuscript_progress_schema_has_category_group_fk0')->on('manuscript_progress_schemas')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('manuscript_progress_type_category_group_id','manuscript_progress_schema_has_category_group_fk1')->on('manuscript_progress_type_category_groups')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manuscript_progress_schema_has_category_groups', function (Blueprint $table) {
            $table->dropForeign('manuscript_progress_schema_has_category_group_fk0');
            $table->dropForeign('manuscript_progress_schema_has_category_group_fk1');
        });
        Schema::dropIfExists('manuscript_progress_schema_has_category_groups');
    }
};
