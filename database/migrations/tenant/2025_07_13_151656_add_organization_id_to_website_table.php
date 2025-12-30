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
        Schema::table('websites', function (Blueprint $table) {

            $table->ulid('organization_id')->nullable()->after('id');

            // Add new foreign key constraints with unique names
            $table->foreign('organization_id', 'websites_organization_id_fk')->on('organizations')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('website_type_id', 'websites_website_type_id_fk')->on('website_types')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('access_policy_id', 'websites_access_policy_id_fk')->on('website_access_policies')->references('id')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('websites', function (Blueprint $table) {
            // Drop the new foreign keys
            $table->dropForeign('websites_organization_id_fk');
            $table->dropForeign('websites_website_type_id_fk');
            $table->dropForeign('websites_access_policy_id_fk');

        });
    }
};
