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
        Schema::create('website_page_has_content_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('website_id')->constrained('websites')->onDelete('cascade');
            $table->foreignId('website_has_page_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('website_page_content_type_id');
            $table->string('name');
            $table->json('content')->nullable();

            $table->unsignedInteger('list_level')->default(0); // For nested lists
            $table->string('list_type')->nullable(); // 'bullet' or 'number'
            $table->unsignedInteger('position')->default(0);
            $table->foreignId('parent_id')->nullable()->constrained('website_page_has_content_blocks')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['website_has_page_id', 'website_page_content_type_id'], 'wp_content_blocks_idx');

            $table->index('position');

            $table->foreign('website_page_content_type_id','website_page_has_content_blocks_fk0')
                ->references('id')
                ->on('website_page_content_types')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_page_has_content_blocks', function (Blueprint $table) {
            $table->dropForeign('website_page_has_content_blocks_fk0');
        });
        Schema::dropIfExists('website_page_has_content_blocks');
    }
};
