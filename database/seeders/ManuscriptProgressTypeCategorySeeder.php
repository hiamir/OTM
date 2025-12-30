<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManuscriptProgressTypeCategorySeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('manuscript_progress_type_categories')->delete();

        \DB::table('manuscript_progress_type_categories')->insert(array (
            0 =>
            array (
                'id' => 1,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'New Submission',
                'slug' => 'new-submission',
                'icon' => 'heroicon-o-pencil',
                'description' => 'New manuscript submissions by author',
                'roles' => '["01hw07ka6q4cz51y82fxh1eg81"]',
                'created_at' => '2023-07-26 08:11:09',
                'updated_at' => '2024-04-29 08:18:59',
            ),
            1 =>
            array (
                'id' => 2,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Initial Quality Check',
                'slug' => 'initial-quality-check',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Ensure that the manuscript has the potential to be accepted.',
                'roles' => '["01hw07ka6q4cz51y82fxh1eg81"]',
                'created_at' => '2023-07-26 08:11:44',
                'updated_at' => '2024-04-29 08:18:02',
            ),
            2 =>
            array (
                'id' => 3,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'EBM Skimming',
                'slug' => 'ebm-skimming',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Reading through the manuscript quickly to see what it is about and assign Reviewers',
                'roles' => '["01hw07ka6nek9q2xksqqm7fx72"]',
                'created_at' => '2023-07-26 08:14:12',
                'updated_at' => '2024-04-29 08:18:44',
            ),
            3 =>
            array (
                'id' => 4,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Peer Review',
                'slug' => 'peer-review',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Independent assessment of manuscript by experts',
                'roles' => '["01hw07ka6hzg0js744hwf1r257", "01hw07ka6kn3axjrb7r29t7kx1", "01hw07ka6m1m8v9xpdkgcxy9w5"]',
                'created_at' => '2023-08-09 08:54:30',
                'updated_at' => '2024-04-29 08:15:43',
            ),
            4 =>
            array (
                'id' => 5,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'EBM Decision',
                'slug' => 'ebm-decision',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Editorial Board Member decision after skimming',
                'roles' => '["01hw07ka6nek9q2xksqqm7fx72"]',
                'created_at' => '2023-08-09 08:57:18',
                'updated_at' => '2024-04-29 08:15:00',
            ),
            5 =>
            array (
                'id' => 6,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Copy Editing',
                'slug' => 'copy-editing',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Process of revising written manuscript ',
                'roles' => '["01hw07ka6p202d2ywsea8m9hg0"]',
                'created_at' => '2023-08-09 08:58:47',
                'updated_at' => '2024-04-29 08:15:50',
            ),
            6 =>
            array (
                'id' => 7,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Layout Editing',
                'slug' => 'layout-editing',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Composition and appearance of a text, graphics, photos or other visual components',
                'roles' => '["01hw07ka6zkeaqsam434810s82"]',
                'created_at' => '2023-08-09 09:02:43',
                'updated_at' => '2024-04-29 08:16:05',
            ),
            7 =>
            array (
                'id' => 8,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Proof Reading',
                'slug' => 'proof-reading',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Process of finding and correcting mistakes in text before it is published',
                'roles' => '["01hw07ka6wbdqq1s1jemrqjvqy"]',
                'created_at' => '2023-08-09 09:03:17',
                'updated_at' => '2024-04-29 08:16:16',
            ),
            8 =>
            array (
                'id' => 9,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Author Proof Reading',
                'slug' => 'author-proof-reading',
                'icon' => 'heroicon-s-beaker',
                'description' => 'process of finding and correcting mistakes in text by Author',
                'roles' => '["01hw07ka6xgyx4a4fqzj6wqad9"]',
                'created_at' => '2023-08-09 09:03:53',
                'updated_at' => '2024-04-29 08:16:26',
            ),
            9 =>
            array (
                'id' => 10,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Extyles Check',
                'slug' => 'extyles-check',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Arranging references in Journal format style',
                'roles' => '["01hw07ka7391ktf0q3gtyn2t2t"]',
                'created_at' => '2023-08-09 09:06:39',
                'updated_at' => '2024-04-29 08:16:34',
            ),
            10 =>
            array (
                'id' => 11,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Final EBM Check',
                'slug' => 'final-ebm-check',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Final Check from Editorial Board Member before publication',
                'roles' => '["01hw07ka6nek9q2xksqqm7fx72"]',
                'created_at' => '2023-08-09 09:09:08',
                'updated_at' => '2024-04-29 08:19:32',
            ),
            11 =>
            array (
                'id' => 12,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Publication',
                'slug' => 'publication',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Format conversion and publish online ',
                'roles' => '["01hw07ka6gz8r2naa641ak18rj"]',
                'created_at' => '2023-08-09 09:12:07',
                'updated_at' => '2024-04-29 08:20:49',
            ),
            12 =>
            array (
                'id' => 13,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Finalize',
                'slug' => 'finalize',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Complete Manuscript Editorial Process',
                'roles' => '["01hw07ka6gz8r2naa641ak18rj"]',
                'created_at' => '2023-08-09 09:12:40',
                'updated_at' => '2024-04-29 08:21:32',
            ),
            13 =>
            array (
                'id' => 14,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Unpublished Check',
                'slug' => 'unpublished-check',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Making sure that work submitted for publication has never been published before',
                'roles' => '["01hw07ka6q4cz51y82fxh1eg81"]',
                'created_at' => '2023-08-15 05:52:39',
                'updated_at' => '2024-04-29 08:22:18',
            ),
            14 =>
            array (
                'id' => 15,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Plagiarism Check',
                'slug' => 'plagiarism-check',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Advanced database software to scan manuscript for matches between Author\'s text and existing texts.',
                'roles' => '["01hw07ka72qtjqh0ahs2snxhqs"]',
                'created_at' => '2023-08-15 05:56:29',
                'updated_at' => '2024-04-29 08:22:25',
            ),
            15 =>
            array (
                'id' => 16,
                'manuscript_progress_type_category_group_id'=>1,
                'name' => 'Submission Check',
                'slug' => 'submission-check',
                'icon' => 'heroicon-s-beaker',
                'description' => 'Initial submission check ',
                'roles' => '["01hw07ka6q4cz51y82fxh1eg81"]',
                'created_at' => '2023-08-16 06:58:18',
                'updated_at' => '2024-04-29 08:22:38',
            ),
        ));


    }
}
