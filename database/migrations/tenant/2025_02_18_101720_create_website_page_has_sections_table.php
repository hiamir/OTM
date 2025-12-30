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
        Schema::create('website_page_has_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('website_id')->constrained('websites')->onDelete('cascade');
            $table->foreignId('website_has_page_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['website_has_page_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_page_has_sections');
    }
};
