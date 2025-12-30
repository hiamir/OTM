<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManuscriptProgressTypeSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('manuscript_progress_types')->delete();

        \DB::table('manuscript_progress_types')->insert(array(
            0 =>
                array(
                    'id' => 2,
                    'manuscript_progress_type_category_id' => 2,
                    'name' => 'The manuscript can be processed for publication (Acceptance)',
                    'created_at' => '2023-07-26 08:23:25',
                    'updated_at' => '2023-08-15 07:48:47',
                    'description' => NULL,
                ),
            1 =>
                array(
                    'id' => 3,
                    'manuscript_progress_type_category_id' => 3,
                    'name' => 'The manuscript can be processed for publication (Acceptance)',
                    'created_at' => '2023-07-26 08:23:51',
                    'updated_at' => '2023-08-15 07:43:54',
                    'description' => NULL,
                ),
            2 =>
                array(
                    'id' => 4,
                    'manuscript_progress_type_category_id' => 3,
                    'name' => 'The manuscript does not reach the required quality standard of this journal (Outright Rejection)',
                    'created_at' => '2023-07-26 08:24:00',
                    'updated_at' => '2023-08-15 07:46:24',
                    'description' => NULL,
                ),
            3 =>
                array(
                    'id' => 5,
                    'manuscript_progress_type_category_id' => 4,
                    'name' => 'Accept without any changes (Acceptance)',
                    'created_at' => '2023-07-26 08:24:10',
                    'updated_at' => '2023-08-15 07:54:14',
                    'description' => 'Publish the manuscript in its original form',
                ),
            4 =>
                array(
                    'id' => 6,
                    'manuscript_progress_type_category_id' => 4,
                    'name' => 'Accept with minor revisions (Acceptance)',
                    'created_at' => '2023-07-26 08:24:22',
                    'updated_at' => '2023-08-15 07:54:40',
                    'description' => 'The journal will publish the manuscript and asks the author to make small corrections',
                ),
            5 =>
                array(
                    'id' => 7,
                    'manuscript_progress_type_category_id' => 4,
                    'name' => 'Accept after major revisions (Conditional Acceptance )',
                    'created_at' => '2023-07-26 08:24:34',
                    'updated_at' => '2023-08-15 07:55:18',
                    'description' => 'Publish the manuscript provided the authors make the changes suggested by the reviewers and/or editors',
                ),
            6 =>
                array(
                    'id' => 8,
                    'manuscript_progress_type_category_id' => 4,
                    'name' => 'Revise and resubmit (Conditional Rejection)',
                    'created_at' => '2023-07-26 08:24:47',
                    'updated_at' => '2023-08-15 07:56:24',
                    'description' => 'Reconsider the manuscript in another round of decision making after the authors make major changes',
                ),
            7 =>
                array(
                    'id' => 9,
                    'manuscript_progress_type_category_id' => 5,
                    'name' => 'Accept without any changes (Acceptance)',
                    'created_at' => '2023-07-26 08:25:01',
                    'updated_at' => '2023-08-15 07:20:03',
                    'description' => 'The journal will publish the manuscript in its original form',
                ),
            8 =>
                array(
                    'id' => 10,
                    'manuscript_progress_type_category_id' => 5,
                    'name' => 'Accept with minor revisions (Acceptance)',
                    'created_at' => '2023-07-26 08:25:17',
                    'updated_at' => '2023-08-15 07:17:53',
                    'description' => 'The journal will publish the manuscript and asks the author to make small corrections',
                ),
            9 =>
                array(
                    'id' => 11,
                    'manuscript_progress_type_category_id' => 5,
                    'name' => 'Accept after major revisions (Conditional Acceptance )',
                    'created_at' => '2023-07-26 08:25:30',
                    'updated_at' => '2023-08-15 07:18:00',
                    'description' => 'The journal will publish the manuscript provided the authors make the changes suggested by the reviewers and/or editors',
                ),
            10 =>
                array(
                    'id' => 12,
                    'manuscript_progress_type_category_id' => 5,
                    'name' => 'Revise and resubmit (Conditional Rejection)',
                    'created_at' => '2023-07-26 08:31:17',
                    'updated_at' => '2023-08-15 07:18:19',
                    'description' => 'The journal is willing to reconsider the manuscript in another round of decision making after the authors make major changes',
                ),
            11 =>
                array(
                    'id' => 13,
                    'manuscript_progress_type_category_id' => 6,
                    'name' => 'There are some questions about the manuscript that need to be clarified',
                    'created_at' => '2023-08-14 06:27:30',
                    'updated_at' => '2023-08-16 08:03:08',
                    'description' => NULL,
                ),
            12 =>
                array(
                    'id' => 14,
                    'manuscript_progress_type_category_id' => 10,
                    'name' => 'References contain errors and require clarification',
                    'created_at' => '2023-08-14 06:32:58',
                    'updated_at' => '2023-08-16 07:38:30',
                    'description' => NULL,
                ),
            13 =>
                array(
                    'id' => 15,
                    'manuscript_progress_type_category_id' => 8,
                    'name' => 'The galley proof contains some errors that need to be corrected',
                    'created_at' => '2023-08-14 06:37:17',
                    'updated_at' => '2023-08-16 08:16:01',
                    'description' => NULL,
                ),
            14 =>
                array(
                    'id' => 16,
                    'manuscript_progress_type_category_id' => 9,
                    'name' => 'The galley proof contains some errors that need to be corrected (Reject)',
                    'created_at' => '2023-08-14 06:38:10',
                    'updated_at' => '2023-08-16 08:24:30',
                    'description' => NULL,
                ),
            15 =>
                array(
                    'id' => 17,
                    'manuscript_progress_type_category_id' => 11,
                    'name' => 'The galley proof contains some errors that need to be corrected (Reject)',
                    'created_at' => '2023-08-14 06:40:18',
                    'updated_at' => '2023-08-16 08:28:48',
                    'description' => NULL,
                ),
            16 =>
                array(
                    'id' => 18,
                    'manuscript_progress_type_category_id' => 12,
                    'name' => 'Error converting manuscript',
                    'created_at' => '2023-08-14 06:42:40',
                    'updated_at' => '2023-08-14 06:42:40',
                    'description' => NULL,
                ),
            17 =>
                array(
                    'id' => 19,
                    'manuscript_progress_type_category_id' => 13,
                    'name' => 'Error finalizing',
                    'created_at' => '2023-08-14 06:42:50',
                    'updated_at' => '2023-08-16 08:41:13',
                    'description' => NULL,
                ),
            18 =>
                array(
                    'id' => 20,
                    'manuscript_progress_type_category_id' => 7,
                    'name' => 'The text, graphics, or photographs need to be revised',
                    'created_at' => '2023-08-14 07:23:16',
                    'updated_at' => '2023-08-16 08:44:25',
                    'description' => NULL,
                ),
            19 =>
                array(
                    'id' => 21,
                    'manuscript_progress_type_category_id' => 2,
                    'name' => 'The manuscript does not reach the required quality standard of this journal (Desk Rejection)',
                    'created_at' => '2023-08-15 06:10:50',
                    'updated_at' => '2023-08-15 07:45:58',
                    'description' => NULL,
                ),
            20 =>
                array(
                    'id' => 22,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 0-10%',
                    'created_at' => '2023-08-15 06:28:21',
                    'updated_at' => '2023-08-15 06:32:17',
                    'description' => NULL,
                ),
            21 =>
                array(
                    'id' => 23,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 10-20%',
                    'created_at' => '2023-08-15 06:28:31',
                    'updated_at' => '2023-08-15 06:32:21',
                    'description' => NULL,
                ),
            22 =>
                array(
                    'id' => 24,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 20-30%',
                    'created_at' => '2023-08-15 06:28:44',
                    'updated_at' => '2023-08-15 06:32:26',
                    'description' => NULL,
                ),
            23 =>
                array(
                    'id' => 25,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 30-40%',
                    'created_at' => '2023-08-15 06:28:55',
                    'updated_at' => '2023-08-15 06:32:31',
                    'description' => NULL,
                ),
            24 =>
                array(
                    'id' => 26,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 40-50%',
                    'created_at' => '2023-08-15 06:29:04',
                    'updated_at' => '2023-08-15 06:32:37',
                    'description' => NULL,
                ),
            25 =>
                array(
                    'id' => 27,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 50-60%',
                    'created_at' => '2023-08-15 06:29:16',
                    'updated_at' => '2023-08-15 06:32:41',
                    'description' => NULL,
                ),
            26 =>
                array(
                    'id' => 28,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 60-70%',
                    'created_at' => '2023-08-15 06:29:26',
                    'updated_at' => '2023-08-15 06:32:48',
                    'description' => NULL,
                ),
            27 =>
                array(
                    'id' => 29,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 70-80%',
                    'created_at' => '2023-08-15 06:29:38',
                    'updated_at' => '2023-08-15 06:32:53',
                    'description' => NULL,
                ),
            28 =>
                array(
                    'id' => 30,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 80-90%',
                    'created_at' => '2023-08-15 06:29:51',
                    'updated_at' => '2023-08-15 06:32:58',
                    'description' => NULL,
                ),
            29 =>
                array(
                    'id' => 31,
                    'manuscript_progress_type_category_id' => 15,
                    'name' => 'Matched text in the manuscript between: 90-100%',
                    'created_at' => '2023-08-15 06:30:00',
                    'updated_at' => '2023-08-15 06:33:04',
                    'description' => NULL,
                ),
            30 =>
                array(
                    'id' => 32,
                    'manuscript_progress_type_category_id' => 14,
                    'name' => 'No previous publication exists for this manuscript (Accept)',
                    'created_at' => '2023-08-15 06:39:19',
                    'updated_at' => '2023-08-16 08:34:50',
                    'description' => NULL,
                ),
            31 =>
                array(
                    'id' => 33,
                    'manuscript_progress_type_category_id' => 14,
                    'name' => 'Manuscript is already published in another journal (Reject)',
                    'created_at' => '2023-08-15 06:40:00',
                    'updated_at' => '2023-08-16 08:35:00',
                    'description' => NULL,
                ),
            32 =>
                array(
                    'id' => 34,
                    'manuscript_progress_type_category_id' => 5,
                    'name' => 'Reject the manuscript (Outright Rejection)',
                    'created_at' => '2023-08-15 07:17:31',
                    'updated_at' => '2023-08-15 07:18:24',
                    'description' => 'The journal will not publish the manuscript or reconsider it even if the authors make major revisions',
                ),
            33 =>
                array(
                    'id' => 35,
                    'manuscript_progress_type_category_id' => 4,
                    'name' => 'Reject the manuscript (Outright Rejection)',
                    'created_at' => '2023-08-15 07:56:58',
                    'updated_at' => '2023-08-15 07:56:58',
                    'description' => 'Publish the manuscript or reconsider it even if the authors make major revisions',
                ),
            34 =>
                array(
                    'id' => 36,
                    'manuscript_progress_type_category_id' => 1,
                    'name' => 'The manuscript looks good and it can be processed further',
                    'created_at' => '2023-08-16 07:00:59',
                    'updated_at' => '2023-08-16 07:18:00',
                    'description' => NULL,
                ),
            35 =>
                array(
                    'id' => 37,
                    'manuscript_progress_type_category_id' => 1,
                    'name' => 'The manuscript is a spam and cannot be processed further ',
                    'created_at' => '2023-08-16 07:01:55',
                    'updated_at' => '2023-08-16 07:19:12',
                    'description' => NULL,
                ),
            36 =>
                array(
                    'id' => 38,
                    'manuscript_progress_type_category_id' => 10,
                    'name' => 'The citation style was formatted according to the journal reference style',
                    'created_at' => '2023-08-16 07:51:32',
                    'updated_at' => '2023-08-16 07:51:32',
                    'description' => NULL,
                ),
            37 =>
                array(
                    'id' => 39,
                    'manuscript_progress_type_category_id' => 10,
                    'name' => 'There were no changes made to the manuscript as the references were formatted correctly',
                    'created_at' => '2023-08-16 07:55:46',
                    'updated_at' => '2023-08-16 07:55:46',
                    'description' => NULL,
                ),
            38 =>
                array(
                    'id' => 40,
                    'manuscript_progress_type_category_id' => 6,
                    'name' => 'The manuscript was revised to improve readability and the text is free of grammatical and factual errors',
                    'created_at' => '2023-08-16 08:09:22',
                    'updated_at' => '2023-08-16 08:11:07',
                    'description' => NULL,
                ),
            39 =>
                array(
                    'id' => 41,
                    'manuscript_progress_type_category_id' => 8,
                    'name' => 'The galley proof free from errors, spelling mistakes and grammer problems',
                    'created_at' => '2023-08-16 08:23:03',
                    'updated_at' => '2023-08-16 08:23:03',
                    'description' => NULL,
                ),
            40 =>
                array(
                    'id' => 42,
                    'manuscript_progress_type_category_id' => 9,
                    'name' => 'There are no errors in the galley proof (Accept)',
                    'created_at' => '2023-08-16 08:27:09',
                    'updated_at' => '2023-08-16 08:32:11',
                    'description' => NULL,
                ),
            41 =>
                array(
                    'id' => 43,
                    'manuscript_progress_type_category_id' => 11,
                    'name' => 'There are no errors in the galley proof, and it is ready for publication (Accept)',
                    'created_at' => '2023-08-16 08:31:47',
                    'updated_at' => '2023-08-16 08:31:47',
                    'description' => NULL,
                ),
            42 =>
                array(
                    'id' => 44,
                    'manuscript_progress_type_category_id' => 12,
                    'name' => 'Manuscript converted successfully and can be finalized',
                    'created_at' => '2023-08-16 08:38:29',
                    'updated_at' => '2023-08-16 08:38:29',
                    'description' => NULL,
                ),
            43 =>
                array(
                    'id' => 45,
                    'manuscript_progress_type_category_id' => 13,
                    'name' => 'Completed successfully',
                    'created_at' => '2023-08-16 08:41:32',
                    'updated_at' => '2023-08-16 08:41:48',
                    'description' => NULL,
                ),
            44 =>
                array(
                    'id' => 46,
                    'manuscript_progress_type_category_id' => 7,
                    'name' => 'The galley proof was produced',
                    'created_at' => '2023-08-16 08:46:22',
                    'updated_at' => '2023-08-16 08:46:50',
                    'description' => NULL,
                ),
        ));


    }
}
