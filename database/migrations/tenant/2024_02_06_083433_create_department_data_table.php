<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('department_data', function (Blueprint $table) {
            $table->id();
            $table->string('prefix')->nullable();
            $table->string('name')->unique();
            $table->foreignId('department_type_id')->constrained('department_types')->onDelete('cascade');
            $table->foreignUlid('organization_id')->nullable()->constrained('organizations', 'id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('department_data');
    }
};
