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
        Schema::create('journal_books', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('journal_id')->constrained('journals')->onDelete('cascade');
            $table->string('name',45);
            $table->integer('volume');
            $table->foreignId('issue_id')->constrained('journal_issues')->onDelete('cascade');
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
        Schema::table('journal_books', function (Blueprint $table) {
            $table->dropForeign('journal_books_fk0');
            $table->dropForeign('journal_books_fk1');
        });
        Schema::dropIfExists('journal_books');
    }
};
