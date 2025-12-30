<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddFullNameToAdminsTable extends Migration
{
    public function up()
    {
        // Check the correct table name (you're checking 'admins' but altering 'users')
        $tableName = 'admins'; // or 'admins' depending on which table you want to modify

        if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'full_name')) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('full_name')
                    ->virtualAs('CONCAT(first_name, " ", last_name)')
                    ->nullable();
            });
        }
    }

    public function down()
    {
        $tableName = 'admins'; // or 'admins' depending on which table you want to modify

        if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'full_name')) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('full_name');
            });
        }
    }
}
