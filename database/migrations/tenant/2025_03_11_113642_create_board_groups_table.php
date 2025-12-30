<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('board_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('board_id')->constrained('boards')->onUpdate('cascade')->onDelete('cascade');
            $table->string('name');
            $table->json('roles')->nullable(); // Add JSON field to store role IDs
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // Unique constraint on board_id and sort
            $table->unique(['board_id', 'sort'], 'board_groups_board_id_sort_unique');
        });

        // Assign sort values for existing records (if any)
        $boardIds = DB::table('board_groups')->distinct()->pluck('board_id');
        foreach ($boardIds as $boardId) {
            DB::table('board_groups')
                ->where('board_id', $boardId)
                ->orderBy('id')
                ->each(function ($group, $index) {
                    DB::table('board_groups')
                        ->where('id', $group->id)
                        ->update(['sort' => $index + 1]);
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('board_groups');
    }
};
