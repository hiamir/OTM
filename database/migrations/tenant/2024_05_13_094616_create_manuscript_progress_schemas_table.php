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
        Schema::create('manuscript_progress_schemas', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->foreignUlid('journal_id')->constrained('journals')->onUpdate('cascade')->onDelete('cascade');
            $table->json('progress');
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
        Schema::dropIfExists('manuscript_progress_schemas');
    }
};
