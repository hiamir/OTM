<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DepartmentDataSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('department_data')->delete();

        \DB::table('department_data')->insert(array (
            0 =>
            array (
                'id' => 1,
                'prefix' =>'Department of',
                'name' => 'Allergy And Immunology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:15:25',
                'updated_at' => '2023-06-01 13:15:25',
            ),
            1 =>
            array (
                'id' => 2,
                'prefix' =>'Department of',
                'name' => 'Anesthesiology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:19:48',
                'updated_at' => '2023-06-01 13:19:48',
            ),
            2 =>
            array (
                'id' => 3,
                'prefix' =>'Department of',
                'name' => 'Dermatology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:21:29',
                'updated_at' => '2023-06-01 13:21:29',
            ),
            3 =>
            array (
                'id' => 4,
                'prefix' =>'Department of',
                'name' => 'Diagnostic Radiology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:31:00',
                'updated_at' => '2023-06-01 13:31:00',
            ),
            4 =>
            array (
                'id' => 5,
                'prefix' =>'Department of',
                'name' => 'Emergency Medicine',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:35:33',
                'updated_at' => '2023-06-01 13:35:33',
            ),
            5 =>
            array (
                'id' => 6,
                'prefix' =>'Department of',
                'name' => 'Family Medicine',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:37:42',
                'updated_at' => '2023-06-01 13:37:42',
            ),
            6 =>
            array (
                'id' => 7,
                'prefix' =>'Department of',
                'name' => 'Internal Medicine',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:38:39',
                'updated_at' => '2023-06-01 13:38:39',
            ),
            7 =>
            array (
                'id' => 8,
                'prefix' =>'Department of',
                'name' => 'Medical Genetics',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-01 13:45:47',
                'updated_at' => '2023-06-01 13:45:47',
            ),
            8 =>
            array (
                'id' => 9,
                'prefix' =>'Department of',
                'name' => 'Neurology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            9 =>
            array (
                'id' => 10,
                'prefix' =>'Department of',
                'name' => 'Nuclear Medicine',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:00:13',
                'updated_at' => '2023-06-05 10:00:13',
            ),
            10 =>
            array (
                'id' => 11,
                'prefix' =>'Department of',
                'name' => 'Obstetrics And Gynecology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:00:56',
                'updated_at' => '2023-06-05 10:00:56',
            ),
            11 =>
            array (
                'id' => 12,
                'prefix' =>'Department of',
                'name' => 'Ophthalmology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            12 =>
            array (
                'id' => 13,
                'prefix' =>'Department of',
                'name' => 'Pathology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            13 =>
            array (
                'id' => 14,
                'prefix' =>'Department of',
                'name' => 'Pediatrics',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            14 =>
            array (
                'id' => 15,
                'prefix' =>'Department of',
                'name' => 'Physical Medicine And Rehabilitation',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            15 =>
            array (
                'id' => 16,
                'prefix' =>'Department of',
                'name' => 'Preventive Medicine',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:09:03',
                'updated_at' => '2023-06-05 10:09:03',
            ),
            16 =>
            array (
                'id' => 17,
                'prefix' =>'Department of',
                'name' => 'Psychiatry',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            17 =>
            array (
                'id' => 18,
                'prefix' =>'Department of',
                'name' => 'Radiation Oncology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:11:48',
                'updated_at' => '2023-06-05 10:11:48',
            ),
            18 =>
            array (
                'id' => 19,
                'prefix' =>'Department of',
                'name' => 'Surgery',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            19 =>
            array (
                'id' => 20,
                'prefix' =>'Department of',
                'name' => 'Urology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            20 =>
            array (
                'id' => 21,
                'prefix' =>'Department of',
                'name' => 'Pharmacology & Clinical Pharmacy',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-07-17 19:14:00',
                'updated_at' => '2023-07-17 19:14:00',
            ),
            21 =>
            array (
                'id' => 22,
                'prefix' =>'',
                'name' => 'Oman Medical Journal',
                'department_type_id' => 2,
                'organization_id' => NULL,
                'created_at' => '2023-07-19 09:05:19',
                'updated_at' => '2023-07-19 09:05:40',
            ),
            22 =>
            array (
                'id' => 24,
                'prefix' =>'Department of',
                'name' => 'Epidemiology',
                'department_type_id' => 1,
                'organization_id' => NULL,
                'created_at' => '2023-07-19 12:31:34',
                'updated_at' => '2023-07-19 12:31:34',
            ),
            23 =>
            array (
                'id' => 25,
                'prefix' =>'Department of',
                'name' => 'Research and Studies',
                'department_type_id' => 3,
                'organization_id' => NULL,
                'created_at' => '2023-07-19 12:43:13',
                'updated_at' => '2023-07-19 12:46:57',
            ),
        ));


    }
}
