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
        Schema::create('websites', function (Blueprint $table) {
            $table->ulid('id')->unique()->primary();
            $table->string('name');
            $table->unsignedBigInteger('website_type_id');
            $table->unsignedBigInteger('access_policy_id')->nullable();
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('website_type_id','website_fk0')->on('website_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('access_policy_id','website_fk1')->on('website_access_policies')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->dropForeign('website_fk0');
            $table->dropForeign('website_fk1');
        });
        Schema::dropIfExists('websites');
    }
};
