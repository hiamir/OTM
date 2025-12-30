<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManuscriptTypeHasDocumentTypeSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('manuscript_type_has_document_types')->delete();

        \DB::table('manuscript_type_has_document_types')->insert(array (
            0 =>
            array (
                'id' => 2,
                'manuscript_type_id' => 1,
                'document_type_id' => 3,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 =>
            array (
                'id' => 9,
                'manuscript_type_id' => 2,
                'document_type_id' => 3,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 =>
            array (
                'id' => 10,
                'manuscript_type_id' => 2,
                'document_type_id' => 4,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 =>
            array (
                'id' => 11,
                'manuscript_type_id' => 3,
                'document_type_id' => 4,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            4 =>
            array (
                'id' => 12,
                'manuscript_type_id' => 4,
                'document_type_id' => 4,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            5 =>
            array (
                'id' => 13,
                'manuscript_type_id' => 4,
                'document_type_id' => 3,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            6 =>
            array (
                'id' => 14,
                'manuscript_type_id' => 4,
                'document_type_id' => 5,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            7 =>
            array (
                'id' => 15,
                'manuscript_type_id' => 5,
                'document_type_id' => 4,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            8 =>
            array (
                'id' => 16,
                'manuscript_type_id' => 6,
                'document_type_id' => 4,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            9 =>
            array (
                'id' => 17,
                'manuscript_type_id' => 7,
                'document_type_id' => 4,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            10 =>
            array (
                'id' => 18,
                'manuscript_type_id' => 8,
                'document_type_id' => 4,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            11 =>
            array (
                'id' => 19,
                'manuscript_type_id' => 8,
                'document_type_id' => 5,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            12 =>
            array (
                'id' => 20,
                'manuscript_type_id' => 8,
                'document_type_id' => 3,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            13 =>
            array (
                'id' => 21,
                'manuscript_type_id' => 8,
                'document_type_id' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            14 =>
            array (
                'id' => 22,
                'manuscript_type_id' => 1,
                'document_type_id' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            15 =>
            array (
                'id' => 23,
                'manuscript_type_id' => 2,
                'document_type_id' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));


    }
}
