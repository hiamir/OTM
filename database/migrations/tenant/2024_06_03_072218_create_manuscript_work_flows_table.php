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
        Schema::create('manuscript_work_flows', function (Blueprint $table) {
            $table->ulid('id')->primary()->unique();
            $table->foreignUlid('manuscript_id')->unique()->constrained('manuscripts')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('manuscript_schema_id')->constrained('manuscript_progress_schemas')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('hours')->nullable();
            $table->dateTime('planned_start_date');
            $table->dateTime('planned_end_date');
            $table->dateTime('actual_start_date')->nullable();
            $table->dateTime('actual_end_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('status_id')->constrained('task_statuses')->onDelete('cascade');
            $table->boolean('isCompleted')->default(false);
            $table->foreignUlid('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignUlid('updated_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

//            $table->foreign('manuscript_id', 'manuscript_work_flow_fk0')->on('manuscripts')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::table('manuscript_work_flows', function (Blueprint $table) {
//            $table->dropForeign('manuscript_work_flow_fk0');
//        });
        Schema::dropIfExists('manuscript_work_flows');
    }
};
