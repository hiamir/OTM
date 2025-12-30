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
        Schema::create('website_main_menu_has_sub_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignID('main_menu_id')->constrained('website_has_main_menus')->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            $table->text('icon');
            $table->string('link');
            $table->integer('submenu_order')->default(0);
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
        Schema::dropIfExists('website_main_menu_has_sub_menus');
    }
};
