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
        // Step 1: Create the table without the sort unique constraint
        Schema::create('board_members', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('user_id')->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignUlid('board_id')->constrained('boards')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedBigInteger('board_group_id')->nullable();
            $table->unsignedBigInteger('board_sub_group_id')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign keys
            $table->foreign('board_group_id')->references('id')->on('board_groups')->onDelete('set null');
            $table->foreign('board_sub_group_id')->references('id')->on('board_sub_groups')->onDelete('set null');

            // Unique constraint on board_id and user_id
            $table->unique(['board_id', 'user_id'], 'board_members_board_id_user_id_unique');
        });

        // Step 2: Reassign sort values for existing records to support independent sorting
        $boardIds = DB::table('board_members')->distinct()->pluck('board_id');
        foreach ($boardIds as $boardId) {
            // Handle records with no board_group_id
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('board_members')
                ->where('board_id', $boardId)
                ->whereNull('board_group_id')
                ->whereNull('deleted_at')
                ->orderBy('sort')
                ->orderBy('id')
                ->each(function ($member, $index) {
                    DB::table('board_members')
                        ->where('id', $member->id)
                        ->update(['sort' => $index + 1]);
                });

            // Get all board_group_ids for this board_id
            $groupIds = DB::table('board_members')
                ->where('board_id', $boardId)
                ->whereNotNull('board_group_id')
                ->whereNull('deleted_at')
                ->distinct()
                ->pluck('board_group_id');

            foreach ($groupIds as $groupId) {
                // Handle records with board_group_id but no board_sub_group_id
                DB::table('board_members')
                    ->where('board_id', $boardId)
                    ->where('board_group_id', $groupId)
                    ->whereNull('board_sub_group_id')
                    ->whereNull('deleted_at')
                    ->orderBy('sort')
                    ->orderBy('id')
                    ->each(function ($member, $index) {
                        DB::table('board_members')
                            ->where('id', $member->id)
                            ->update(['sort' => $index + 1]);
                    });

                // Get all board_sub_group_ids for this board_group_id
                $subGroupIds = DB::table('board_members')
                    ->where('board_id', $boardId)
                    ->where('board_group_id', $groupId)
                    ->whereNotNull('board_sub_group_id')
                    ->whereNull('deleted_at')
                    ->distinct()
                    ->pluck('board_sub_group_id');

                foreach ($subGroupIds as $subGroupId) {
                    // Reassign sort values for each board_sub_group_id
                    DB::table('board_members')
                        ->where('board_id', $boardId)
                        ->where('board_group_id', $groupId)
                        ->where('board_sub_group_id', $subGroupId)
                        ->whereNull('deleted_at')
                        ->orderBy('sort')
                        ->orderBy('id')
                        ->each(function ($member, $index) {
                            DB::table('board_members')
                                ->where('id', $member->id)
                                ->update(['sort' => $index + 1]);
                        });
                }
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('board_members');
    }
};
