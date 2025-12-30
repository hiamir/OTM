<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('board_sub_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('board_id')->constrained('boards')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('board_group_id')->constrained('board_groups')->onUpdate('cascade')->onDelete('cascade');
            $table->string('name');
            $table->json('roles')->nullable(); // Add JSON field to store role IDs
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['board_group_id', 'sort'], 'board_sub_groups_board_group_id_sort_unique');
        });

        // Populate board_id for existing records and assign sort values
        $this->populateBoardId();
        $this->initializeSortValues();
    }

    public function down(): void
    {
        Schema::dropIfExists('board_sub_groups');
    }

    protected function populateBoardId(): void
    {
        if (Schema::hasTable('board_sub_groups') && DB::table('board_sub_groups')->exists()) {
            DB::table('board_sub_groups')
                ->join('board_groups', 'board_sub_groups.board_group_id', '=', 'board_groups.id')
                ->update([
                    'board_sub_groups.board_id' => DB::raw('board_groups.board_id'),
                ]);
        }
    }

    protected function initializeSortValues(): void
    {
        // Only run if there are existing records
        if (Schema::hasTable('board_sub_groups') && DB::table('board_sub_groups')->exists()) {
            $boardIds = DB::table('board_sub_groups')->distinct()->pluck('board_id');

            foreach ($boardIds as $boardId) {
                $boardGroupIds = DB::table('board_sub_groups')
                    ->where('board_id', $boardId)
                    ->distinct()
                    ->pluck('board_group_id');

                foreach ($boardGroupIds as $boardGroupId) {
                    $subGroups = DB::table('board_sub_groups')
                        ->where('board_id', $boardId)
                        ->where('board_group_id', $boardGroupId)
                        ->orderBy('id')
                        ->get();

                    // First set all sort values to a temporary high number
                    DB::table('board_sub_groups')
                        ->where('board_id', $boardId)
                        ->where('board_group_id', $boardGroupId)
                        ->update(['sort' => DB::raw('id + 10000')]);

                    // Then set the proper sequential sort values
                    foreach ($subGroups as $index => $subGroup) {
                        DB::table('board_sub_groups')
                            ->where('id', $subGroup->id)
                            ->update(['sort' => $index + 1]);
                    }
                }
            }
        }
    }
};
