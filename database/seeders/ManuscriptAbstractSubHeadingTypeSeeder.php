<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManuscriptAbstractSubHeadingTypeSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        DB::table('manuscript_abstract_sub_heading_types')->delete();

        DB::table('manuscript_abstract_sub_heading_types')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Objectives',
                'created_at' => '2023-05-02 11:47:35',
                'slug' => 'objectives',
                'updated_at' => '2023-05-02 12:46:35',
            ),
            1 =>
            array (
                'id' => 3,
                'name' => 'Methods',
                'created_at' => '2023-05-02 12:53:31',
                'slug' => 'methods',
                'updated_at' => '2023-05-02 12:53:31',
            ),
            2 =>
            array (
                'id' => 4,
                'name' => 'Results',
                'created_at' => '2023-05-02 12:53:37',
                'slug' => 'results',
                'updated_at' => '2023-05-02 12:53:37',
            ),
            3 =>
            array (
                'id' => 5,
                'name' => 'Conclusions',
                'created_at' => '2023-05-02 12:53:44',
                'slug' => 'conslusions',
                'updated_at' => '2023-05-02 12:53:44',
            ),
            4 =>
            array (
                'id' => 6,
                'name' => 'Background',
                'created_at' => '2023-05-02 12:54:20',
                'slug' => 'backgrounds',
                'updated_at' => '2023-05-02 12:54:20',
            ),
            5 =>
            array (
                'id' => 7,
                'name' => 'No Abstract',
                'created_at' => '2023-05-02 12:57:03',
                'slug' => 'no-abstract',
                'updated_at' => '2023-07-02 12:13:43',
            ),
            6 =>
            array (
                'id' => 8,
                'name' => 'Abstract',
                'created_at' => '2023-07-05 04:54:01',
                'slug' => 'abstract',
                'updated_at' => '2023-07-05 04:54:01',
            ),
        ));


    }
}
