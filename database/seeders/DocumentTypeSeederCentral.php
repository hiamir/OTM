<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DocumentTypeSeederCentral extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('document_types')->delete();

        \DB::table('document_types')->insert(array (
            0 =>
                array (
                    'id' => 1,
                    'name' => 'Image Files',
                    'collection_name' => 'images',
                    'menu_name' => 'Download Images',
                    'menu_color' => 'primary',
                    'icon' => 'heroicon-o-photo',
                    'upload_file_type' => '["4", "6", "5"]',
                    'upload_file_hint' => '"Upload Images file. Please compress all the images in to any one of the formats \'zip\' or \'rar\'',
                    'description' => 'Manuscript file must a Microsoft Word document',
                    'created_at' => '2023-05-25 13:46:13',
                    'updated_at' => '2023-05-28 07:40:10',
                ),



        ));


    }
}
