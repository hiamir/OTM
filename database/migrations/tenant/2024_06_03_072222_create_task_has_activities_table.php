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
        Schema::create('task_has_activities', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('task_id')->constrained('manuscript_work_flow_has_tasks')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('manuscript_progress_type_categories')->onDelete('cascade');
            $table->foreignUlid('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignUlid('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignUlid('updated_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('status_id')->constrained('task_statuses')->onDelete('cascade');
            $table->integer('hours');
            $table->dateTime('planned_start_date');
            $table->dateTime('planned_end_date');
            $table->dateTime('actual_start_date');
            $table->dateTime('actual_end_date');
            $table->text('notes');
            $table->boolean('isCompleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_has_activities');
    }
};
