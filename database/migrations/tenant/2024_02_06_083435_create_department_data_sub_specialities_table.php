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
        Schema::create('department_data_sub_specialities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_data_speciality_id');
            $table->string('name');
            $table->timestamps();

            $table->foreign('department_data_speciality_id', 'department_data_sub_specialities_fk0')->on('department_data_specialities')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('department_sub_specialities', function (Blueprint $table) {
            $table->dropForeign('department_data_sub_specialities_fk0');
        });
        Schema::dropIfExists('department_data_sub_specialities');
    }
};
