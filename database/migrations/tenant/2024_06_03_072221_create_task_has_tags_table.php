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
        Schema::create('task_has_tags', function (Blueprint $table) {
            $table->foreignUlid('task_id')->constrained('manuscript_work_flow_has_tasks')->onDelete('cascade');
            $table->foreignId('tag_id')->constrained('task_tags')->references('id')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_has_tags');
    }
};
