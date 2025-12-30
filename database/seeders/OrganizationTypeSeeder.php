<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class OrganizationTypeSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('organization_types')->delete();

        \DB::table('organization_types')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'University',
                'created_at' => '2023-07-06 12:49:19',
                'updated_at' => '2023-07-06 12:49:21',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Hosptial',
                'created_at' => '2023-07-06 09:02:07',
                'updated_at' => '2023-07-06 09:02:07',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Centre',
                'created_at' => '2023-07-06 09:02:38',
                'updated_at' => '2023-07-06 09:02:38',
            ),
        ));


    }
}
