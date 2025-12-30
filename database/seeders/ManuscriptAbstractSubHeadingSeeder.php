<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManuscriptAbstractSubHeadingSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        DB::table('manuscript_abstract_sub_headings')->delete();

        DB::table('manuscript_abstract_sub_headings')->insert(array (
            0 =>
            array (
                'id' => 5,
                'manuscript_type_id' => 2,
                'manuscript_abstract_sub_heading_id' => 1,
                'created_at' => '2023-07-02 13:39:44',
                'updated_at' => '2023-07-02 13:39:44',
            ),
            1 =>
            array (
                'id' => 6,
                'manuscript_type_id' => 2,
                'manuscript_abstract_sub_heading_id' => 3,
                'created_at' => '2023-07-02 13:44:22',
                'updated_at' => '2023-07-02 13:44:22',
            ),
            2 =>
            array (
                'id' => 7,
                'manuscript_type_id' => 2,
                'manuscript_abstract_sub_heading_id' => 4,
                'created_at' => '2023-07-02 13:44:26',
                'updated_at' => '2023-07-02 13:44:26',
            ),
            3 =>
            array (
                'id' => 8,
                'manuscript_type_id' => 2,
                'manuscript_abstract_sub_heading_id' => 5,
                'created_at' => '2023-07-02 13:45:27',
                'updated_at' => '2023-07-02 13:45:27',
            ),
            4 =>
            array (
                'id' => 9,
                'manuscript_type_id' => 1,
                'manuscript_abstract_sub_heading_id' => 8,
                'created_at' => '2023-07-05 06:42:49',
                'updated_at' => '2023-07-05 06:42:49',
            ),
            5 =>
            array (
                'id' => 11,
                'manuscript_type_id' => 9,
                'manuscript_abstract_sub_heading_id' => 1,
                'created_at' => '2023-07-05 07:20:41',
                'updated_at' => '2023-07-05 07:20:41',
            ),
            6 =>
            array (
                'id' => 12,
                'manuscript_type_id' => 9,
                'manuscript_abstract_sub_heading_id' => 3,
                'created_at' => '2023-07-05 07:20:50',
                'updated_at' => '2023-07-05 07:20:50',
            ),
            7 =>
            array (
                'id' => 13,
                'manuscript_type_id' => 9,
                'manuscript_abstract_sub_heading_id' => 4,
                'created_at' => '2023-07-05 07:20:56',
                'updated_at' => '2023-07-05 07:20:56',
            ),
            8 =>
            array (
                'id' => 14,
                'manuscript_type_id' => 9,
                'manuscript_abstract_sub_heading_id' => 5,
                'created_at' => '2023-07-05 07:21:02',
                'updated_at' => '2023-07-05 07:21:02',
            ),
            9 =>
            array (
                'id' => 18,
                'manuscript_type_id' => 4,
                'manuscript_abstract_sub_heading_id' => 8,
                'created_at' => '2023-07-05 07:25:07',
                'updated_at' => '2023-07-05 07:25:07',
            ),
        ));


    }
}
