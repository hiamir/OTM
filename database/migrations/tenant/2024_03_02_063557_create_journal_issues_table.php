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
        Schema::create('journal_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('journal_id')->constrained('journals')->references('id')->onDelete('cascade');
            $table->dateTime('issue_month');
            $table->integer('year');
            $table->integer('number');
            $table->string('name',45)->unique();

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
        Schema::dropIfExists('journal_issues');
    }
};
