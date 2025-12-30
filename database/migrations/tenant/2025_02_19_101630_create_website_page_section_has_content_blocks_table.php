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
        Schema::create('website_page_section_has_content_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('website_id') ->constrained('websites');
            $table->unsignedBigInteger('website_has_page_id');
            $table->unsignedBigInteger('website_page_has_section_id');

            $table->foreignId('parent_id')->nullable()->constrained('website_page_section_has_content_blocks')->onDelete('cascade');

            $table->unsignedInteger('list_level')->default(0); // For nested lists
            $table->string('list_type')->nullable(); // 'bullet' or 'number'
            $table->string('name');
            $table->string('slug')->unique();
            $table->json('content');
            $table->integer('position')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Shortened index name
            $table->index(['website_page_has_section_id', 'position'], 'website_page_section_has_content_blocks_idx0');

            // Shortened foreign key constraint names
            $table->foreign('website_has_page_id','website_page_section_has_content_blocks_fk0')
                ->references('id')
                ->on('website_has_pages')
                ->onDelete('cascade');

            $table->foreign('website_page_has_section_id','website_page_section_has_content_blocks_fk1')
                ->references('id')
                ->on('website_page_has_sections')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_page_section_has_content_blocks', function (Blueprint $table) {
            $table->dropForeign('website_page_section_has_content_blocks_fk0');
            $table->dropForeign('website_page_section_has_content_blocks_fk1');
            $table->dropIndex('wp_content_blocks_section_order_idx');
        });
        Schema::dropIfExists('website_page_section_has_content_blocks');
    }
};
