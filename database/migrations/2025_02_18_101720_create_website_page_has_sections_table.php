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
            $table->foreignId('website_has_page_id')
                ->constrained('website_pages')
                ->onDelete('cascade'); // Deletes sections if the related page is deleted
            $table->string('name');
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->softDeletes(); // Adds deleted_at column for soft deletes

            $table->index(['website_has_page_id', 'order']);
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
