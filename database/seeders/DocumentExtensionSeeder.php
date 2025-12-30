<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DocumentExtensionSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('document_extensions')->delete();

        \DB::table('document_extensions')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Microsoft Word',
                'format' => 'application/msword',
                'extension' => '.doc',
                'created_at' => '2023-05-28 07:25:54',
                'updated_at' => '2023-05-28 07:25:54',
            ),
            1 =>
            array (
                'id' => 2,
            'name' => 'Microsoft Word (OpenXML)',
                'format' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'extension' => '.docx',
                'created_at' => '2023-05-28 07:26:28',
                'updated_at' => '2023-05-28 07:26:28',
            ),
            2 =>
            array (
                'id' => 3,
            'name' => 'Adobe Portable Document Format (PDF)',
                'format' => 'application/pdf',
                'extension' => '.pdf',
                'created_at' => '2023-05-28 07:27:08',
                'updated_at' => '2023-05-28 07:27:08',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'ZIP archive',
                'format' => 'application/zip',
                'extension' => '.zip',
                'created_at' => '2023-05-28 07:27:40',
                'updated_at' => '2023-05-28 07:27:40',
            ),
            4 =>
            array (
                'id' => 5,
                'name' => '7-zip',
                'format' => 'application/x-7z-compressed',
                'extension' => 'application/x-7z-compressed',
                'created_at' => '2023-05-28 07:28:00',
                'updated_at' => '2023-05-28 07:28:00',
            ),
            5 =>
            array (
                'id' => 6,
                'name' => 'RAR archive',
                'format' => 'application/vnd.rar',
                'extension' => '.rar',
                'created_at' => '2023-05-28 07:28:28',
                'updated_at' => '2023-05-28 07:28:28',
            ),
        ));


    }
}
