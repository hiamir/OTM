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
        Schema::create('websites', function (Blueprint $table) {
            $table->ulid('id')->unique()->primary();
            $table->ulid('organization_id')->after('id');
            $table->ulid('department_id')->nullable()->after('organization_id');
            $table->unsignedBigInteger('website_type_id');
            $table->unsignedBigInteger('access_policy_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // FOREIGN KEYS
            $table->foreign('organization_id', 'websites_organization_id_fk')
                ->on('organizations')
                ->references('id')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('department_id', 'websites_department_id_fk')
                ->on('departments')
                ->references('id')
                ->onUpdate('cascade')
                ->onDelete('set null');
            $table->foreign('website_type_id', 'websites_website_type_id_fk')
                ->on('website_types')
                ->references('id')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreign('access_policy_id', 'websites_access_policy_id_fk')
                ->on('website_access_policies')
                ->references('id')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->dropForeign('websites_organization_id_fk');
            $table->dropForeign('websites_department_id_fk');
            $table->dropForeign('websites_website_type_id_fk');
            $table->dropForeign('websites_access_policy_id_fk');
        });
        Schema::dropIfExists('websites');
    }
};
