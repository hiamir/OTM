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
        Schema::create('manuscripts', function (Blueprint $table) {
            $table->ulid('id')->unique()->primary();
            $table->foreignUlid('journal_id')->constrained('journals')->onDelete('cascade');
            $table->foreignId('manuscript_type_id')->constrained('manuscript_types')->onDelete('cascade');
            $table->string('submission_id',45)->unique()->nullable();
            $table->string('reference_id',45)->unique()->nullable();
            $table->string('edm_reference_id',45)->unique()->nullable();
            $table->string('doi',45)->nullable();
            $table->string('title');
            $table->string('sub_title')->nullable();
            $table->json('authors');
            $table->json('abstract')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('manuscripts');
    }
};
