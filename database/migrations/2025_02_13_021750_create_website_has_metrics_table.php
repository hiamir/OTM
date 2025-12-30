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
        Schema::create('website_has_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('website_id')->constrained('websites')->onDelete('cascade');
            $table->string('name'); // Metric name
            $table->decimal('value', 8, 3)->nullable(); // Numeric value
            $table->string('unit')->nullable(); // Unit (e.g., "days", "%", etc.)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_has_metrics');
    }
};
