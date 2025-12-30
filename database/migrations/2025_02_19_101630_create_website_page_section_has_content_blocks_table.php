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
            $table->unsignedBigInteger('website_page_has_section_id');
            $table->foreignId('website_page_content_type_id')
                ->constrained('website_page_content_types')
                ->onDelete('cascade');
            $table->integer('position')->default(0);
            $table->text('content');
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('parent_id')->nullable()->constrained('website_page_section_has_content_blocks')->onDelete('cascade');

            // Shortened index name
            $table->index(['website_page_has_section_id', 'order'], 'wp_content_blocks_section_order_idx');
            $table->fullText('content');

            // Shortened foreign key constraint names
            $table->foreign('website_page_has_section_id', 'wp_content_blocks_fk_section')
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
            $table->dropForeign('wp_content_blocks_fk_section');
            $table->dropIndex('wp_content_blocks_section_order_idx');
        });
        Schema::dropIfExists('website_page_section_has_content_blocks');
    }
};
