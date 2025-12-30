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
        Schema::create('manuscript_work_flow_has_tasks', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('workflow_id')->constrained('manuscript_work_flows')->onDelete('cascade');
            $table->foreignId('category_group_id')->constrained('manuscript_progress_type_category_groups')->onDelete('cascade');
            $table->foreignUlid('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('hours')->nullable();
            $table->dateTime('planned_start_date');
            $table->dateTime('planned_end_date');
            $table->dateTime('actual_start_date')->nullable();
            $table->dateTime('actual_end_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('status_id')->constrained('task_statuses')->onDelete('cascade');
            $table->boolean('is_completed')->default(false);
            $table->foreignUlid('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignUlid('updated_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
