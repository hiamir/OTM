<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DepartmentDataSubSpecialitySeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('department_data_sub_specialities')->delete();

        \DB::table('department_data_sub_specialities')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Surgical critical care',
                'department_data_speciality_id' => 157,
                'created_at' => '2023-06-25 09:53:52',
                'updated_at' => '2023-06-25 09:53:52',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Craniofacial surgery',
                'department_data_speciality_id' => 159,
                'created_at' => '2023-06-25 10:06:06',
                'updated_at' => '2023-06-25 10:06:06',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Hand surgery',
                'department_data_speciality_id' => 159,
                'created_at' => '2023-06-25 10:06:11',
                'updated_at' => '2023-06-25 10:06:11',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'Endovascular surgical neuroradiology',
                'department_data_speciality_id' => 160,
                'created_at' => '2023-06-25 10:06:48',
                'updated_at' => '2023-06-25 10:06:48',
            ),
            4 =>
            array (
                'id' => 5,
                'name' => 'Adult reconstructive orthopaedics',
                'department_data_speciality_id' => 161,
                'created_at' => '2023-06-25 10:07:15',
                'updated_at' => '2023-06-25 10:07:15',
            ),
            5 =>
            array (
                'id' => 6,
                'name' => 'Foot and ankle orthopaedics',
                'department_data_speciality_id' => 161,
                'created_at' => '2023-06-25 10:07:25',
                'updated_at' => '2023-06-25 10:07:25',
            ),
            6 =>
            array (
                'id' => 7,
                'name' => 'Musculoskeletal oncology',
                'department_data_speciality_id' => 161,
                'created_at' => '2023-06-25 10:08:29',
                'updated_at' => '2023-06-25 10:08:29',
            ),
            7 =>
            array (
                'id' => 8,
                'name' => 'Orthopaedic sports medicine',
                'department_data_speciality_id' => 161,
                'created_at' => '2023-06-25 10:17:42',
                'updated_at' => '2023-06-25 10:17:42',
            ),
            8 =>
            array (
                'id' => 9,
                'name' => 'Pediatric otolaryngology',
                'department_data_speciality_id' => 167,
                'created_at' => '2023-06-25 10:18:09',
                'updated_at' => '2023-06-25 10:18:09',
            ),
            9 =>
            array (
                'id' => 10,
                'name' => 'Neonatal',
                'department_data_speciality_id' => 169,
                'created_at' => '2023-06-25 10:18:41',
                'updated_at' => '2023-06-25 10:18:41',
            ),
            10 =>
            array (
                'id' => 11,
                'name' => 'Prenatal',
                'department_data_speciality_id' => 169,
                'created_at' => '2023-06-25 10:18:52',
                'updated_at' => '2023-06-25 10:18:52',
            ),
            11 =>
            array (
                'id' => 12,
                'name' => 'Trauma',
                'department_data_speciality_id' => 169,
                'created_at' => '2023-06-25 10:19:00',
                'updated_at' => '2023-06-25 10:19:00',
            ),
            12 =>
            array (
                'id' => 13,
                'name' => 'Pediatric oncology',
                'department_data_speciality_id' => 169,
                'created_at' => '2023-06-25 10:19:03',
                'updated_at' => '2023-06-25 10:19:03',
            ),
            13 =>
            array (
                'id' => 14,
                'name' => 'Congenital cardiac surgery',
                'department_data_speciality_id' => 171,
                'created_at' => '2023-06-25 10:19:21',
                'updated_at' => '2023-06-25 10:19:21',
            ),
            14 =>
            array (
                'id' => 15,
                'name' => 'Thoracic surgery-integrated',
                'department_data_speciality_id' => 171,
                'created_at' => '2023-06-25 10:19:27',
                'updated_at' => '2023-06-25 10:19:27',
            ),
            15 =>
            array (
                'id' => 16,
                'name' => 'Acute Leukemia/Myelodysplasia',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 11:59:38',
                'updated_at' => '2023-07-19 11:59:38',
            ),
            16 =>
            array (
                'id' => 17,
                'name' => 'Bone Marrow Transplant',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 11:59:56',
                'updated_at' => '2023-07-19 11:59:56',
            ),
            17 =>
            array (
                'id' => 18,
                'name' => 'CAR-T Cell Therapy',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 11:59:58',
                'updated_at' => '2023-07-19 11:59:58',
            ),
            18 =>
            array (
                'id' => 19,
                'name' => 'Chronic Lymphoproliferative Disorders',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:00:06',
                'updated_at' => '2023-07-19 12:00:06',
            ),
            19 =>
            array (
                'id' => 20,
                'name' => 'Coagulation Disorders',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:00:22',
                'updated_at' => '2023-07-19 12:00:22',
            ),
            20 =>
            array (
                'id' => 21,
                'name' => 'Core Consultative Hematology',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:00:37',
                'updated_at' => '2023-07-19 12:00:37',
            ),
            21 =>
            array (
                'id' => 22,
                'name' => 'Integrative Oncology',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:01:10',
                'updated_at' => '2023-07-19 12:01:10',
            ),
            22 =>
            array (
                'id' => 23,
                'name' => 'Lymphoma',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:17:38',
                'updated_at' => '2023-07-19 12:17:38',
            ),
            23 =>
            array (
                'id' => 24,
                'name' => 'Myeloma, Amyloidosis, Dysproteinemia',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:17:45',
                'updated_at' => '2023-07-19 12:17:45',
            ),
            24 =>
            array (
                'id' => 25,
                'name' => 'Myeloproliferative Disorders',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:17:53',
                'updated_at' => '2023-07-19 12:17:53',
            ),
            25 =>
            array (
                'id' => 26,
                'name' => 'Pediatric Hematology/Oncology',
                'department_data_speciality_id' => 62,
                'created_at' => '2023-07-19 12:18:04',
                'updated_at' => '2023-07-19 12:18:18',
            ),
        ));


    }
}
