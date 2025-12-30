<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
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
                'name' => 'Manuscript File',
                'collection_name' => 'manuscripts',
                'menu_name' => 'Download Manuscript',
                'menu_color' => 'primary',
                'icon' => 'heroicon-o-document',
                'upload_file_type' => '["1", "2"]',
                'upload_file_hint' => '"Upload manuscript Images file \'doc\' or \'docx\'',
                'description' => 'Manuscript file must a Microsoft Word document',
                'created_at' => '2023-05-25 13:32:33',
                'updated_at' => '2023-05-28 07:36:42',
            ),
            1 =>
            array (
                'id' => 3,
                'name' => 'Image Files',
                'collection_name' => 'images',
                'menu_name' => 'Download Images',
                'menu_color' => 'primary',
                'icon' => 'heroicon-o-photo',
                'upload_file_type' => '["4", "6", "5"]',
                'upload_file_hint' => '"Upload manuscript Images file. Please compress all the images in to any one of the formats \'zip\' or \'rar\'',
                'description' => 'Manuscript file must a Microsoft Word document',
                'created_at' => '2023-05-25 13:46:13',
                'updated_at' => '2023-05-28 07:40:10',
            ),
            2 =>
            array (
                'id' => 4,
                'name' => 'Author Agreement',
                'collection_name' => 'author_agreements',
                'menu_name' => 'Download Agreement',
                'menu_color' => 'primary',
                'icon' => 'heroicon-o-check-badge',
                'upload_file_type' => '["3"]',
                'upload_file_hint' => '"Upload Author Agreement Form in \'pdf\' format',
                'description' => 'Manuscript file must a Microsoft Word document',
                'created_at' => '2023-05-25 13:47:51',
                'updated_at' => '2023-05-28 07:40:23',
            ),
            3 =>
            array (
                'id' => 5,
                'name' => 'Consent Form',
                'collection_name' => 'consent_forms',
                'menu_name' => 'Download Consent',
                'menu_color' => 'primary',
                'icon' => 'heroicon-o-check-badge',
                'upload_file_type' => '["3"]',
                'upload_file_hint' => 'Upload Author Agreement Form in \'pdf\' format',
                'description' => 'Manuscript file must a Microsoft Word document',
                'created_at' => '2023-05-25 13:49:05',
                'updated_at' => '2023-05-28 07:40:33',
            ),
            4 =>
            array (
                'id' => 6,
                'name' => 'Ethical Approval',
                'collection_name' => 'ethical_approvals',
                'menu_name' => 'Download Ethical Approval',
                'menu_color' => 'primary',
                'icon' => 'heroicon-o-clipboard-document-check',
                'upload_file_type' => '["3"]',
                'upload_file_hint' => 'Upload Consent Form in \'pdf\' format"',
                'description' => 'Manuscript file must a Microsoft Word document',
                'created_at' => '2023-05-25 13:50:19',
                'updated_at' => '2023-05-28 07:40:41',
            ),
        ));


    }
}
