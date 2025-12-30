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
        Schema::create('website_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('website_id')
                ->nullable()
                ->constrained('websites');
            $table->foreignId('website_page_type_id')
                ->nullable()
                ->constrained('website_page_types')
                ->onDelete('set null'); // Sets page_type_id to null if the related page_type is deleted
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_title')->nullable();
            $table->json('og_tags')->nullable();
            $table->boolean('published')->default(false);
            $table->timestamps();
            $table->softDeletes(); // Adds deleted_at column for soft deletes

            $table->index(['website_page_type_id', 'slug']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_pages');
    }
};
