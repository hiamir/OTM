<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StateTypeSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        DB::table('state_types')->delete();

        DB::table('state_types')->insert(array (
            0 =>
                array (
                    'id' => 1,
                    'name' => 'None',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            1 =>
                array (
                    'id' => 2,
                    'name' => 'Region',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            2 =>
                array (
                    'id' => 3,
                    'name' => 'County',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            3 =>
                array (
                    'id' => 4,
                    'name' => 'State',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            4 =>
                array (
                    'id' => 5,
                    'name' => 'Capital Territory',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            5 =>
                array (
                    'id' => 6,
                    'name' => 'City',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 10:10:20',
                ),
            6 =>
                array (
                    'id' => 7,
                    'name' => 'District',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            7 =>
                array (
                    'id' => 8,
                    'name' => 'Division',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            8 =>
                array (
                    'id' => 9,
                    'name' => 'Province',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            9 =>
                array (
                    'id' => 10,
                    'name' => 'Territory',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            10 =>
                array (
                    'id' => 11,
                    'name' => 'Department',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            11 =>
                array (
                    'id' => 12,
                    'name' => 'Autonomous Region',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            12 =>
                array (
                    'id' => 13,
                    'name' => 'Arctic Region',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            13 =>
                array (
                    'id' => 14,
                    'name' => 'City With County Rights',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            14 =>
                array (
                    'id' => 15,
                    'name' => 'Capital City',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            15 =>
                array (
                    'id' => 16,
                    'name' => 'Islands / Groups Of Islands',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            16 =>
                array (
                    'id' => 17,
                    'name' => 'Outlying Area',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            17 =>
                array (
                    'id' => 18,
                    'name' => 'Canton',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            18 =>
                array (
                    'id' => 19,
                    'name' => 'Free Municipal Consortium',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            19 =>
                array (
                    'id' => 20,
                    'name' => 'Decentralized Regional Entity',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            20 =>
                array (
                    'id' => 21,
                    'name' => 'Capital District',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            21 =>
                array (
                    'id' => 22,
                    'name' => 'Federal Dependency',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            22 =>
                array (
                    'id' => 23,
                    'name' => 'Municipality',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            23 =>
                array (
                    'id' => 24,
                    'name' => 'Special Administrative Region',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            24 =>
                array (
                    'id' => 25,
                    'name' => 'Governorate',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            25 =>
                array (
                    'id' => 26,
                    'name' => 'Special Municipality',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            26 =>
                array (
                    'id' => 27,
                    'name' => 'Dependency',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            27 =>
                array (
                    'id' => 28,
                    'name' => 'Prefecture',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            28 =>
                array (
                    'id' => 29,
                    'name' => 'Federal District',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            29 =>
                array (
                    'id' => 30,
                    'name' => 'Autonomous Municipality',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            30 =>
                array (
                    'id' => 31,
                    'name' => 'Union Territory',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            31 =>
                array (
                    'id' => 32,
                    'name' => 'Republic',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            32 =>
                array (
                    'id' => 33,
                    'name' => 'Overseas Collectivity',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            33 =>
                array (
                    'id' => 34,
                    'name' => 'Metropolitan Region',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            34 =>
                array (
                    'id' => 35,
                    'name' => 'Overseas Region',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            35 =>
                array (
                    'id' => 36,
                    'name' => 'Metropolitan Collectivity With Special Status',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            36 =>
                array (
                    'id' => 37,
                    'name' => 'European Collectivity',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            37 =>
                array (
                    'id' => 38,
                    'name' => 'Metropolitan Department',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            38 =>
                array (
                    'id' => 39,
                    'name' => 'Overseas Territory',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            39 =>
                array (
                    'id' => 40,
                    'name' => 'Se-z',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            40 =>
                array (
                    'id' => 41,
                    'name' => 'Municipalities',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
            41 =>
                array (
                    'id' => 42,
                    'name' => 'Island',
                    'created_at' => '2023-06-20 11:48:11',
                    'updated_at' => '2023-06-20 07:49:39',
                ),
        ));


    }
}
