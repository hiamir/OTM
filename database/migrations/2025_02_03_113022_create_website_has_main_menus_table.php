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
        Schema::create('website_has_main_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('website_id')->constrained('websites')->onDelete('cascade');
            $table->string('name');
            $table->string('link')->nullable();
            $table->enum('type', ['dropdown', 'link']);
            $table->integer('menu_order')->default(0);
            $table->boolean('show_in_right_panel')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_has_main_menus');
    }
};
