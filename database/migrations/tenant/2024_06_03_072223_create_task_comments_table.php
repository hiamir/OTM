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
        Schema::create('task_has_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('task_id')->constrained('manuscript_work_flow_has_tasks')->onDelete('cascade');
            $table->foreignUlid('activity_id')->constrained('task_has_activities')->onDelete('cascade');
            $table->string('title');
            $table->text('content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_has_comments');
    }
};
