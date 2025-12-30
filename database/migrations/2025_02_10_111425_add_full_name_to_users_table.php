<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class AddFullNameToUsersTable extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE users ADD full_name VARCHAR(255) GENERATED ALWAYS AS (CONCAT(first_name, " ", last_name)) VIRTUAL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE users DROP COLUMN full_name');
    }

};
