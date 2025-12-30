<?php
// database/migrations/[timestamp]_create_password_reset_logs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::dropIfExists('password_reset_logs');

        Schema::create('password_reset_logs', function (Blueprint $table) {
            $table->id();
            $table->uuidMorphs('resetable'); // For UUIDs instead of numeric IDs
            $table->timestamp('reset_at');
            $table->string('ip_address', 45)->nullable();
            $table->uuidMorphs('initiator'); // For UUID initiators
            $table->timestamps();

            $table->index(['resetable_type', 'resetable_id', 'reset_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('password_reset_logs');
    }
};
