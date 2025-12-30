<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DepartmentTypesSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('department_types')->delete();

        \DB::table('department_types')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Medical',
                'prefix' => 'MED',
                'created_at' => '2024-04-03 04:59:50',
                'updated_at' => '2024-04-04 07:52:00',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Academic',
                'prefix' => 'ACD',
                'created_at' => '2024-04-03 05:04:23',
                'updated_at' => '2024-04-03 05:04:23',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Journal',
                'prefix' => 'JR',
                'created_at' => '2024-04-03 05:04:38',
                'updated_at' => '2024-04-04 07:54:47',
            ),
        ));


    }
}
