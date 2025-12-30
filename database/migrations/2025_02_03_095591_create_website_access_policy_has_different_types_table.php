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
        Schema::create('website_access_policy_has_different_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('website_access_policy_id');
            $table->string('name');
            $table->text('description');
            $table->timestamps();

//          FOREIGN KEYS
            $table->foreign('website_access_policy_id','website_access_policy_has_different_types_fk0')->on('website_access_policies')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_access_policy_has_different_types', function (Blueprint $table) {
            $table->dropForeign('website_access_policy_has_different_types_fk0');
        });
        Schema::dropIfExists('website_access_policy_has_different_types');
    }
};
