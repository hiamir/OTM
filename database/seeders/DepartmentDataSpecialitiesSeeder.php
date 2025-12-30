<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentDataSpecialitiesSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        DB::table('department_data_specialities')->delete();

        DB::table('department_data_specialities')->insert(array (
            0 =>
            array (
                'id' => 1,
                'department_data_id' => 2,
                'name' => 'Critical Care Medicine',
                'created_at' => '2023-06-04 06:44:17',
                'updated_at' => '2023-06-05 09:38:46',
            ),
            1 =>
            array (
                'id' => 2,
                'department_data_id' => 7,
                'name' => 'Advanced Heart Failure And Transplant Cardiology',
                'created_at' => '2023-06-04 10:01:38',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            2 =>
            array (
                'id' => 3,
                'department_data_id' => 4,
                'name' => 'Abdominal Radiology',
                'created_at' => '2023-06-04 11:01:53',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            3 =>
            array (
                'id' => 4,
                'department_data_id' => 4,
                'name' => 'Breast Imaging',
                'created_at' => '2023-06-04 11:02:31',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            4 =>
            array (
                'id' => 5,
                'department_data_id' => 7,
                'name' => 'Cardiovascular Disease',
                'created_at' => '2023-06-04 11:08:30',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            5 =>
            array (
                'id' => 6,
                'department_data_id' => 2,
                'name' => 'Hospice And Palliative Care',
                'created_at' => '2023-06-05 05:36:49',
                'updated_at' => '2023-06-05 09:38:46',
            ),
            6 =>
            array (
                'id' => 10,
                'department_data_id' => 2,
                'name' => 'Pain Medicine',
                'created_at' => '2023-06-05 09:38:46',
                'updated_at' => '2023-06-05 09:38:46',
            ),
            7 =>
            array (
                'id' => 11,
                'department_data_id' => 2,
                'name' => 'Pediatric Anesthesiology',
                'created_at' => '2023-06-05 09:38:47',
                'updated_at' => '2023-06-05 09:38:47',
            ),
            8 =>
            array (
                'id' => 12,
                'department_data_id' => 2,
                'name' => 'Sleep Medicine',
                'created_at' => '2023-06-05 09:38:47',
                'updated_at' => '2023-06-05 09:38:47',
            ),
            9 =>
            array (
                'id' => 13,
                'department_data_id' => 3,
                'name' => 'Dermatopathology',
                'created_at' => '2023-06-05 09:39:40',
                'updated_at' => '2023-06-05 09:39:40',
            ),
            10 =>
            array (
                'id' => 14,
                'department_data_id' => 3,
                'name' => 'Pediatric Dermatology',
                'created_at' => '2023-06-05 09:39:40',
                'updated_at' => '2023-06-05 09:39:40',
            ),
            11 =>
            array (
                'id' => 15,
                'department_data_id' => 3,
                'name' => 'Procedural Dermatology',
                'created_at' => '2023-06-05 09:39:40',
                'updated_at' => '2023-06-05 09:39:40',
            ),
            12 =>
            array (
                'id' => 16,
                'department_data_id' => 4,
                'name' => 'Cardiothoracic Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            13 =>
            array (
                'id' => 17,
                'department_data_id' => 4,
                'name' => 'Cardiovascular Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            14 =>
            array (
                'id' => 18,
                'department_data_id' => 4,
                'name' => 'Chest Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            15 =>
            array (
                'id' => 19,
                'department_data_id' => 4,
                'name' => 'Emergency Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            16 =>
            array (
                'id' => 20,
                'department_data_id' => 4,
                'name' => 'Endovascular Surgical Neuroradiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            17 =>
            array (
                'id' => 21,
                'department_data_id' => 4,
                'name' => 'Gastrointestinal Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            18 =>
            array (
                'id' => 22,
                'department_data_id' => 4,
                'name' => 'Genitourinary Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            19 =>
            array (
                'id' => 23,
                'department_data_id' => 4,
                'name' => 'Head And Neck Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            20 =>
            array (
                'id' => 24,
                'department_data_id' => 4,
                'name' => 'Interventional Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            21 =>
            array (
                'id' => 25,
                'department_data_id' => 4,
                'name' => 'Musculoskeletal Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            22 =>
            array (
                'id' => 26,
                'department_data_id' => 4,
                'name' => 'Neuroradiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            23 =>
            array (
                'id' => 27,
                'department_data_id' => 4,
                'name' => 'Nuclear Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            24 =>
            array (
                'id' => 28,
                'department_data_id' => 4,
                'name' => 'Pediatric Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            25 =>
            array (
                'id' => 29,
                'department_data_id' => 4,
                'name' => 'Radiation Oncology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            26 =>
            array (
                'id' => 30,
                'department_data_id' => 4,
                'name' => 'Vascular And Interventional Radiology',
                'created_at' => '2023-06-05 09:42:17',
                'updated_at' => '2023-06-05 09:42:17',
            ),
            27 =>
            array (
                'id' => 43,
                'department_data_id' => 5,
                'name' => 'Anesthesiology Critical Care Medicine',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            28 =>
            array (
                'id' => 44,
                'department_data_id' => 5,
                'name' => 'Emergency Medical Services',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            29 =>
            array (
                'id' => 45,
                'department_data_id' => 5,
                'name' => 'Hospice And Palliative Medicine',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            30 =>
            array (
                'id' => 46,
                'department_data_id' => 5,
                'name' => 'Internal Medicine / Critical Care Medicine',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            31 =>
            array (
                'id' => 47,
                'department_data_id' => 5,
                'name' => 'Medical Toxicology',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            32 =>
            array (
                'id' => 48,
                'department_data_id' => 5,
                'name' => 'Pain Medicine',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            33 =>
            array (
                'id' => 49,
                'department_data_id' => 5,
                'name' => 'Pediatric Emergency Medicine',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            34 =>
            array (
                'id' => 50,
                'department_data_id' => 5,
                'name' => 'Sports Medicine',
                'created_at' => '2023-06-05 09:51:51',
                'updated_at' => '2023-06-05 09:51:51',
            ),
            35 =>
            array (
                'id' => 51,
                'department_data_id' => 6,
                'name' => 'Adolescent Medicine',
                'created_at' => '2023-06-05 09:53:46',
                'updated_at' => '2023-06-05 09:53:46',
            ),
            36 =>
            array (
                'id' => 52,
                'department_data_id' => 6,
                'name' => 'Geriatric Medicine',
                'created_at' => '2023-06-05 09:53:46',
                'updated_at' => '2023-06-05 09:53:46',
            ),
            37 =>
            array (
                'id' => 53,
                'department_data_id' => 6,
                'name' => 'Hospice And Palliative Medicine',
                'created_at' => '2023-06-05 09:53:46',
                'updated_at' => '2023-06-05 09:53:46',
            ),
            38 =>
            array (
                'id' => 54,
                'department_data_id' => 6,
                'name' => 'Pain Medicine',
                'created_at' => '2023-06-05 09:53:46',
                'updated_at' => '2023-06-05 09:53:46',
            ),
            39 =>
            array (
                'id' => 55,
                'department_data_id' => 6,
                'name' => 'Sleep Medicine',
                'created_at' => '2023-06-05 09:53:46',
                'updated_at' => '2023-06-05 09:53:46',
            ),
            40 =>
            array (
                'id' => 56,
                'department_data_id' => 6,
                'name' => 'Sports Medicine',
                'created_at' => '2023-06-05 09:53:46',
                'updated_at' => '2023-06-05 09:53:46',
            ),
            41 =>
            array (
                'id' => 57,
                'department_data_id' => 7,
                'name' => 'Clinical Cardiac Electrophysiology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            42 =>
            array (
                'id' => 58,
                'department_data_id' => 7,
                'name' => 'Critical Care Medicine',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            43 =>
            array (
                'id' => 59,
                'department_data_id' => 7,
                'name' => 'Endocrinology, Diabetes, And Metabolism',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            44 =>
            array (
                'id' => 60,
                'department_data_id' => 7,
                'name' => 'Gastroenterology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            45 =>
            array (
                'id' => 61,
                'department_data_id' => 7,
                'name' => 'Geriatric Medicine',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            46 =>
            array (
                'id' => 62,
                'department_data_id' => 7,
                'name' => 'Hematology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            47 =>
            array (
                'id' => 63,
                'department_data_id' => 7,
                'name' => 'Hematology And Oncology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            48 =>
            array (
                'id' => 64,
                'department_data_id' => 7,
                'name' => 'Infectious Disease',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            49 =>
            array (
                'id' => 65,
                'department_data_id' => 7,
                'name' => 'Internal Medicine',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            50 =>
            array (
                'id' => 66,
                'department_data_id' => 7,
                'name' => 'Interventional Cardiology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            51 =>
            array (
                'id' => 67,
                'department_data_id' => 7,
                'name' => 'Nephrology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            52 =>
            array (
                'id' => 68,
                'department_data_id' => 7,
                'name' => 'Oncology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            53 =>
            array (
                'id' => 69,
                'department_data_id' => 7,
                'name' => 'Pediatric Internal Medicine',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            54 =>
            array (
                'id' => 70,
                'department_data_id' => 7,
                'name' => 'Pulmonary Disease',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            55 =>
            array (
                'id' => 71,
                'department_data_id' => 7,
                'name' => 'Pulmonary Disease And Critical Care Medicine',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            56 =>
            array (
                'id' => 72,
                'department_data_id' => 7,
                'name' => 'Rheumatology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            57 =>
            array (
                'id' => 73,
                'department_data_id' => 7,
                'name' => 'Sleep Medicine',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            58 =>
            array (
                'id' => 74,
                'department_data_id' => 7,
                'name' => 'Sports Medicine',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            59 =>
            array (
                'id' => 75,
                'department_data_id' => 7,
                'name' => 'Transplant Hepatology',
                'created_at' => '2023-06-05 09:56:53',
                'updated_at' => '2023-06-05 09:56:53',
            ),
            60 =>
            array (
                'id' => 76,
                'department_data_id' => 8,
                'name' => 'Biochemical Genetics',
                'created_at' => '2023-06-05 09:57:58',
                'updated_at' => '2023-06-05 09:57:58',
            ),
            61 =>
            array (
                'id' => 77,
                'department_data_id' => 8,
                'name' => 'Clinical Cytogenetics',
                'created_at' => '2023-06-05 09:57:58',
                'updated_at' => '2023-06-05 09:57:58',
            ),
            62 =>
            array (
                'id' => 78,
                'department_data_id' => 8,
                'name' => 'Clinical Genetics',
                'created_at' => '2023-06-05 09:57:58',
                'updated_at' => '2023-06-05 09:57:58',
            ),
            63 =>
            array (
                'id' => 79,
                'department_data_id' => 8,
                'name' => 'Molecular Genetic Pathology',
                'created_at' => '2023-06-05 09:57:58',
                'updated_at' => '2023-06-05 09:57:58',
            ),
            64 =>
            array (
                'id' => 80,
                'department_data_id' => 9,
                'name' => 'Brain Injury Medicine',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            65 =>
            array (
                'id' => 81,
                'department_data_id' => 9,
                'name' => 'Child Neurology',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            66 =>
            array (
                'id' => 82,
                'department_data_id' => 9,
                'name' => 'Clinical Neurophysiology',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            67 =>
            array (
                'id' => 83,
                'department_data_id' => 9,
                'name' => 'Endovascular Surgical Neuroradiology',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            68 =>
            array (
                'id' => 84,
                'department_data_id' => 9,
                'name' => 'Hospice And Palliative Medicine',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            69 =>
            array (
                'id' => 85,
                'department_data_id' => 9,
                'name' => 'Neurodevelopmental Disabilities',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            70 =>
            array (
                'id' => 86,
                'department_data_id' => 9,
                'name' => 'Neuromuscular Medicine',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            71 =>
            array (
                'id' => 87,
                'department_data_id' => 9,
                'name' => 'Pain Medicine',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            72 =>
            array (
                'id' => 88,
                'department_data_id' => 9,
                'name' => 'Sleep Medicine',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            73 =>
            array (
                'id' => 89,
                'department_data_id' => 9,
                'name' => 'Vascular Neurology',
                'created_at' => '2023-06-05 09:59:31',
                'updated_at' => '2023-06-05 09:59:31',
            ),
            74 =>
            array (
                'id' => 90,
                'department_data_id' => 11,
                'name' => 'Female Pelvic Medicine And Reconstructive Surgery',
                'created_at' => '2023-06-05 10:00:56',
                'updated_at' => '2023-06-05 10:00:56',
            ),
            75 =>
            array (
                'id' => 91,
                'department_data_id' => 11,
                'name' => 'Gynecologic Oncology',
                'created_at' => '2023-06-05 10:00:56',
                'updated_at' => '2023-06-05 10:00:56',
            ),
            76 =>
            array (
                'id' => 92,
                'department_data_id' => 11,
                'name' => 'Maternal-fetal Medicine',
                'created_at' => '2023-06-05 10:00:56',
                'updated_at' => '2023-06-05 10:00:56',
            ),
            77 =>
            array (
                'id' => 93,
                'department_data_id' => 11,
                'name' => 'Reproductive Endocrinologists And Infertility',
                'created_at' => '2023-06-05 10:00:56',
                'updated_at' => '2023-06-05 10:00:56',
            ),
            78 =>
            array (
                'id' => 94,
                'department_data_id' => 12,
                'name' => 'Anterior Segment/cornea Ophthalmology',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            79 =>
            array (
                'id' => 95,
                'department_data_id' => 12,
                'name' => 'Glaucoma Ophthalmology',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            80 =>
            array (
                'id' => 96,
                'department_data_id' => 12,
                'name' => 'Neuro-ophthalmology',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            81 =>
            array (
                'id' => 97,
                'department_data_id' => 12,
                'name' => 'Ocular Oncology',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            82 =>
            array (
                'id' => 98,
                'department_data_id' => 12,
                'name' => 'Oculoplastics/orbit',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            83 =>
            array (
                'id' => 99,
                'department_data_id' => 12,
                'name' => 'Ophthalmic Plastic & Reconstructive Surgery',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            84 =>
            array (
                'id' => 100,
                'department_data_id' => 12,
                'name' => 'Retina/uveitis',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            85 =>
            array (
                'id' => 101,
                'department_data_id' => 12,
                'name' => 'Strabismus/pediatric Ophthalmology',
                'created_at' => '2023-06-05 10:02:19',
                'updated_at' => '2023-06-05 10:02:19',
            ),
            86 =>
            array (
                'id' => 102,
                'department_data_id' => 13,
                'name' => 'Anatomical Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            87 =>
            array (
                'id' => 103,
                'department_data_id' => 13,
                'name' => 'Blood Banking And Transfusion Medicine',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            88 =>
            array (
                'id' => 104,
                'department_data_id' => 13,
                'name' => 'Chemical Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            89 =>
            array (
                'id' => 105,
                'department_data_id' => 13,
                'name' => 'Clinical Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            90 =>
            array (
                'id' => 106,
                'department_data_id' => 13,
                'name' => 'Clinical Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            91 =>
            array (
                'id' => 107,
                'department_data_id' => 13,
                'name' => 'Forensic Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            92 =>
            array (
                'id' => 108,
                'department_data_id' => 13,
                'name' => 'Genetic Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            93 =>
            array (
                'id' => 109,
                'department_data_id' => 13,
                'name' => 'Hematology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            94 =>
            array (
                'id' => 110,
                'department_data_id' => 13,
                'name' => 'Immunopathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            95 =>
            array (
                'id' => 111,
                'department_data_id' => 13,
                'name' => 'Medical Microbiology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            96 =>
            array (
                'id' => 112,
                'department_data_id' => 13,
                'name' => 'Molecular Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            97 =>
            array (
                'id' => 113,
                'department_data_id' => 13,
                'name' => 'Neuropathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            98 =>
            array (
                'id' => 114,
                'department_data_id' => 13,
                'name' => 'Pediatric Pathology',
                'created_at' => '2023-06-05 10:04:26',
                'updated_at' => '2023-06-05 10:04:26',
            ),
            99 =>
            array (
                'id' => 115,
                'department_data_id' => 14,
                'name' => 'Adolescent Medicine',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            100 =>
            array (
                'id' => 116,
                'department_data_id' => 14,
                'name' => 'Child Abuse Pediatrics',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            101 =>
            array (
                'id' => 117,
                'department_data_id' => 14,
                'name' => 'Developmental-behavioral Pediatrics',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            102 =>
            array (
                'id' => 118,
                'department_data_id' => 14,
                'name' => 'Neonatal-perinatal Medicine',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            103 =>
            array (
                'id' => 119,
                'department_data_id' => 14,
                'name' => 'Pediatric Cardiology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            104 =>
            array (
                'id' => 120,
                'department_data_id' => 14,
                'name' => 'Pediatric Critical Care Medicine',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            105 =>
            array (
                'id' => 121,
                'department_data_id' => 14,
                'name' => 'Pediatric Endocrinology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            106 =>
            array (
                'id' => 122,
                'department_data_id' => 14,
                'name' => 'Pediatric Gastroenterology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            107 =>
            array (
                'id' => 123,
                'department_data_id' => 14,
                'name' => 'Pediatric Hematology-oncology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            108 =>
            array (
                'id' => 124,
                'department_data_id' => 14,
                'name' => 'Pediatric Infectious Diseases',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            109 =>
            array (
                'id' => 125,
                'department_data_id' => 14,
                'name' => 'Pediatric Nephrology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            110 =>
            array (
                'id' => 126,
                'department_data_id' => 14,
                'name' => 'Pediatric Pulmonology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            111 =>
            array (
                'id' => 127,
                'department_data_id' => 14,
                'name' => 'Pediatric Pulmonology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            112 =>
            array (
                'id' => 128,
                'department_data_id' => 14,
                'name' => 'Pediatric Sports Medicine',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            113 =>
            array (
                'id' => 129,
                'department_data_id' => 14,
                'name' => 'Pediatric Transplant Hepatology',
                'created_at' => '2023-06-05 10:06:54',
                'updated_at' => '2023-06-05 10:06:54',
            ),
            114 =>
            array (
                'id' => 130,
                'department_data_id' => 15,
                'name' => 'Brain Injury Medicine',
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            115 =>
            array (
                'id' => 131,
                'department_data_id' => 15,
                'name' => 'Hospice And Palliative Medicine',
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            116 =>
            array (
                'id' => 132,
                'department_data_id' => 15,
                'name' => 'Neuromuscular Medicine',
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            117 =>
            array (
                'id' => 133,
                'department_data_id' => 15,
                'name' => 'Pain Medicine',
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            118 =>
            array (
                'id' => 134,
                'department_data_id' => 15,
                'name' => 'Pediatric Rehabilitation Medicine',
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            119 =>
            array (
                'id' => 135,
                'department_data_id' => 15,
                'name' => 'Spinal Cord Injury Medicine',
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            120 =>
            array (
                'id' => 136,
                'department_data_id' => 15,
                'name' => 'Sports Medicine',
                'created_at' => '2023-06-05 10:08:16',
                'updated_at' => '2023-06-05 10:08:16',
            ),
            121 =>
            array (
                'id' => 137,
                'department_data_id' => 16,
                'name' => 'Aerospace Medicine',
                'created_at' => '2023-06-05 10:09:03',
                'updated_at' => '2023-06-05 10:09:03',
            ),
            122 =>
            array (
                'id' => 138,
                'department_data_id' => 16,
                'name' => 'Medical Toxicology',
                'created_at' => '2023-06-05 10:09:03',
                'updated_at' => '2023-06-05 10:09:03',
            ),
            123 =>
            array (
                'id' => 139,
                'department_data_id' => 16,
                'name' => 'Occupational Medicine',
                'created_at' => '2023-06-05 10:09:03',
                'updated_at' => '2023-06-05 10:09:03',
            ),
            124 =>
            array (
                'id' => 140,
                'department_data_id' => 16,
                'name' => 'Public Health Medicine',
                'created_at' => '2023-06-05 10:09:03',
                'updated_at' => '2023-06-05 10:09:03',
            ),
            125 =>
            array (
                'id' => 141,
                'department_data_id' => 17,
                'name' => 'Addiction Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            126 =>
            array (
                'id' => 142,
                'department_data_id' => 17,
                'name' => 'Administrative Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            127 =>
            array (
                'id' => 143,
                'department_data_id' => 17,
                'name' => 'Child And Adolescent Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            128 =>
            array (
                'id' => 144,
                'department_data_id' => 17,
                'name' => 'Community Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            129 =>
            array (
                'id' => 145,
                'department_data_id' => 17,
                'name' => 'Consultation/liaison Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            130 =>
            array (
                'id' => 146,
                'department_data_id' => 17,
                'name' => 'Emergency Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            131 =>
            array (
                'id' => 147,
                'department_data_id' => 17,
                'name' => 'Forensic Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            132 =>
            array (
                'id' => 148,
                'department_data_id' => 17,
                'name' => 'Geriatric Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            133 =>
            array (
                'id' => 149,
                'department_data_id' => 17,
                'name' => 'Mental Retardation Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            134 =>
            array (
                'id' => 150,
                'department_data_id' => 17,
                'name' => 'Military Psychiatry',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            135 =>
            array (
                'id' => 151,
                'department_data_id' => 17,
                'name' => 'Pain Medicine',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            136 =>
            array (
                'id' => 152,
                'department_data_id' => 17,
                'name' => 'Psychiatric Research',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            137 =>
            array (
                'id' => 153,
                'department_data_id' => 17,
                'name' => 'Psychosomatic Medicine',
                'created_at' => '2023-06-05 10:11:12',
                'updated_at' => '2023-06-05 10:11:12',
            ),
            138 =>
            array (
                'id' => 154,
                'department_data_id' => 18,
                'name' => 'Hospice And Palliative Medicine',
                'created_at' => '2023-06-05 10:11:48',
                'updated_at' => '2023-06-05 10:11:48',
            ),
            139 =>
            array (
                'id' => 155,
                'department_data_id' => 18,
                'name' => 'Pain Medicine',
                'created_at' => '2023-06-05 10:11:48',
                'updated_at' => '2023-06-05 10:11:48',
            ),
            140 =>
            array (
                'id' => 156,
                'department_data_id' => 19,
                'name' => 'Colon And Rectal Surgery',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            141 =>
            array (
                'id' => 157,
                'department_data_id' => 19,
                'name' => 'General Surgery ',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            142 =>
            array (
                'id' => 158,
                'department_data_id' => 19,
                'name' => 'Gynecologic Oncology',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            143 =>
            array (
                'id' => 159,
                'department_data_id' => 19,
                'name' => 'Plastic Surgery',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            144 =>
            array (
                'id' => 160,
                'department_data_id' => 19,
                'name' => 'Neurological Surgery ',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            145 =>
            array (
                'id' => 161,
                'department_data_id' => 19,
                'name' => 'Ophthalmic Surgery',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            146 =>
            array (
                'id' => 162,
                'department_data_id' => 19,
                'name' => 'Oral And Maxillofacial Surgery',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            147 =>
            array (
                'id' => 163,
                'department_data_id' => 19,
                'name' => 'Orthopaedic Surgery ',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            148 =>
            array (
                'id' => 164,
                'department_data_id' => 19,
                'name' => 'Orthopaedic Surgery Of The Spine',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            149 =>
            array (
                'id' => 165,
                'department_data_id' => 19,
                'name' => 'Orthopaedic Trauma',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            150 =>
            array (
                'id' => 166,
                'department_data_id' => 19,
                'name' => 'Pediatric Orthopaedics',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            151 =>
            array (
                'id' => 167,
                'department_data_id' => 19,
                'name' => 'Otolaryngology',
                'created_at' => '2023-06-05 10:15:09',
                'updated_at' => '2023-06-05 10:15:09',
            ),
            152 =>
            array (
                'id' => 168,
                'department_data_id' => 19,
                'name' => 'Otology Neurotology',
                'created_at' => '2023-06-05 10:16:51',
                'updated_at' => '2023-06-05 10:16:51',
            ),
            153 =>
            array (
                'id' => 169,
                'department_data_id' => 19,
                'name' => 'Pediatric Surgery ',
                'created_at' => '2023-06-05 10:16:51',
                'updated_at' => '2023-06-05 10:16:51',
            ),
            154 =>
            array (
                'id' => 170,
                'department_data_id' => 19,
                'name' => 'Surgical Intensivists, Specializing In Critical Care Patients',
                'created_at' => '2023-06-05 10:16:51',
                'updated_at' => '2023-06-05 10:16:51',
            ),
            155 =>
            array (
                'id' => 171,
                'department_data_id' => 19,
                'name' => 'Thoracic Surgery ',
                'created_at' => '2023-06-05 10:16:51',
                'updated_at' => '2023-06-05 10:16:51',
            ),
            156 =>
            array (
                'id' => 172,
                'department_data_id' => 19,
                'name' => 'Vascular Surgery',
                'created_at' => '2023-06-05 10:16:51',
                'updated_at' => '2023-06-05 10:16:51',
            ),
            157 =>
            array (
                'id' => 173,
                'department_data_id' => 20,
                'name' => 'Pediatric Urology',
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            158 =>
            array (
                'id' => 174,
                'department_data_id' => 20,
                'name' => 'Urologic Oncology',
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            159 =>
            array (
                'id' => 175,
                'department_data_id' => 20,
                'name' => 'Renal Transplant',
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            160 =>
            array (
                'id' => 176,
                'department_data_id' => 20,
                'name' => 'Male Infertility',
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            161 =>
            array (
                'id' => 177,
                'department_data_id' => 20,
                'name' => 'Calculi',
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            162 =>
            array (
                'id' => 178,
                'department_data_id' => 20,
                'name' => 'Female Urology',
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            163 =>
            array (
                'id' => 179,
                'department_data_id' => 20,
                'name' => 'Neurourology',
                'created_at' => '2023-06-05 10:18:38',
                'updated_at' => '2023-06-05 10:18:38',
            ),
            164 =>
            array (
                'id' => 182,
                'department_data_id' => 24,
                'name' => 'Cancer Epidemiology and Cancer Prevention',
                'created_at' => '2023-07-19 12:33:12',
                'updated_at' => '2023-07-19 12:33:12',
            ),
            165 =>
            array (
                'id' => 183,
                'department_data_id' => 24,
                'name' => 'Cardiovascular',
                'created_at' => '2023-07-19 12:33:25',
                'updated_at' => '2023-07-19 12:33:25',
            ),
            166 =>
            array (
                'id' => 184,
                'department_data_id' => 24,
                'name' => 'Clinical',
                'created_at' => '2023-07-19 12:33:44',
                'updated_at' => '2023-07-19 12:33:44',
            ),
            167 =>
            array (
                'id' => 185,
                'department_data_id' => 24,
                'name' => 'Environmental and Occupational',
                'created_at' => '2023-07-19 12:33:53',
                'updated_at' => '2023-07-19 12:33:53',
            ),
            168 =>
            array (
                'id' => 186,
                'department_data_id' => 24,
                'name' => 'Infectious Disease',
                'created_at' => '2023-07-19 12:34:10',
                'updated_at' => '2023-07-19 12:34:10',
            ),
            169 =>
            array (
                'id' => 187,
                'department_data_id' => 24,
                'name' => 'Neuro-Psychiatric',
                'created_at' => '2023-07-19 12:34:20',
                'updated_at' => '2023-07-19 12:34:20',
            ),
            170 =>
            array (
                'id' => 188,
                'department_data_id' => 24,
                'name' => 'Nutritional',
                'created_at' => '2023-07-19 12:34:26',
                'updated_at' => '2023-07-19 12:34:26',
            ),
            171 =>
            array (
                'id' => 189,
                'department_data_id' => 24,
                'name' => 'Pharmacoepidemiology',
                'created_at' => '2023-07-19 12:34:34',
                'updated_at' => '2023-07-19 12:34:34',
            ),
            172 =>
            array (
                'id' => 190,
                'department_data_id' => 24,
                'name' => 'Reproductive, Perinatal and Pediatric',
                'created_at' => '2023-07-19 12:34:42',
                'updated_at' => '2023-07-19 12:34:55',
            ),
        ));


    }
}
