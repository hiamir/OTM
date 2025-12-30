<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManuscriptProgressTypeCategoryGroupSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {

        \DB::table('manuscript_progress_type_category_groups')->delete();

        \DB::table('manuscript_progress_type_category_groups')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Submission',
                'order'=>1,
                'created_at' => '2023-07-26 08:11:09',
                'updated_at' => '2024-04-29 08:18:59',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Skimming',
                'order'=>2,
                'created_at' => '2023-07-26 08:11:44',
                'updated_at' => '2024-04-29 08:18:02',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Revision',
                'order'=>3,
                'created_at' => '2023-07-26 08:14:12',
                'updated_at' => '2024-04-29 08:18:44',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'Editorial Office',
                'order'=>4,
                'created_at' => '2023-08-09 08:54:30',
                'updated_at' => '2024-04-29 08:15:43',
            ),
            4 =>
                array (
                    'id' => 5,
                    'name' => 'Finalize',
                    'order'=>5,
                    'created_at' => '2023-08-09 08:54:30',
                    'updated_at' => '2024-04-29 08:15:43',
                ),
        ));


    }
}
