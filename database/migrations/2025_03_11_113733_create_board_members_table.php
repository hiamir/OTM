<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('board_members', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('user_id')->constrained('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('board_id')->constrained('boards')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedBigInteger('board_group_id')->nullable();
            // Optional assignment to a group
            $table->date('start_date');
            $table->date('end_date')->nullable(); // Nullable indicates ongoing membership
            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('board_group_id')->references('id')->on('board_groups')->onDelete('set null');

            // Ensure a user isn't assigned to the same board more than once
            $table->unique(['board_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('board_members');
    }
};
