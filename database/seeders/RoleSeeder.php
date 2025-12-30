<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('roles')->delete();

        \DB::table('roles')->insert(array(
            0 =>
                array(
                    'id' => '01hw07ka672c8ysrvbr5qaxsx6',
                    'name' => 'Super Admin',
                    'guard_name' => 'admin',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            1 =>
                array(
                    'id' => '01hw07ka69dw4rxf5038rhed5a',
                    'name' => 'Administrator',
                    'guard_name' => 'admin',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            2 =>
                array(
                    'id' => '01hw07ka6a8zmwzvbedb251r4r',
                    'name' => 'Moderator',
                    'guard_name' => 'admin',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            3 =>
                array(
                    'id' => '01hw07ka6bekz1gdve1j4kg1gt',
                    'name' => 'Owner-Admin',
                    'guard_name' => 'admin',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-22 06:11:09',
                ),
            4 =>
                array(
                    'id' => '01hw07ka6c2xqeaseb2dj8vyex',
                    'name' => 'Owner',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            5 =>
                array(
                    'id' => '01hw07ka6dwg4tc3fxtwjnp6fk',
                    'name' => 'Super User',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            6 =>
                array(
                    'id' => '01hw07ka6eq9hjegddx3qst5nz',
                    'name' => 'Super Manager',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            7 =>
                array(
                    'id' => '01hw07ka6gz8r2naa641ak18rj',
                    'name' => 'Manager',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            8 =>
                array(
                    'id' => '01hw07ka6hzg0js744hwf1r257',
                    'name' => 'Editor-in-Chief',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            9 =>
                array(
                    'id' => '01hw07ka6jt4yehnx3p1wth75d',
                    'name' => 'Moderator',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            10 =>
                array(
                    'id' => '01hw07ka6kn3axjrb7r29t7kx1',
                    'name' => 'Associate Editor',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            11 =>
                array(
                    'id' => '01hw07ka6m1m8v9xpdkgcxy9w5',
                    'name' => 'Statistics Editor',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            12 =>
                array(
                    'id' => '01hw07ka6nek9q2xksqqm7fx72',
                    'name' => 'Editorial Board Member',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            13 =>
                array(
                    'id' => '01hw07ka6p202d2ywsea8m9hg0',
                    'name' => 'Medical editor',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            14 =>
                array(
                    'id' => '01hw07ka6q4cz51y82fxh1eg81',
                    'name' => 'Manuscript Checker',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            15 =>
                array(
                    'id' => '01hw07ka6r9gt2jjs7w9ffggh9',
                    'name' => 'Graphics Designer',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            16 =>
                array(
                    'id' => '01hw07ka6saqf854cw6x6sfhh1',
                    'name' => 'Web Designer',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            17 =>
                array(
                    'id' => '01hw07ka6vprxvz61nxs75nrec',
                    'name' => 'Web Developer',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            18 =>
                array(
                    'id' => '01hw07ka6wbdqq1s1jemrqjvqy',
                    'name' => 'Proof Reader',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            19 =>
                array(
                    'id' => '01hw07ka6xgyx4a4fqzj6wqad9',
                    'name' => 'Author',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            20 =>
                array(
                    'id' => '01hw07ka6xgyx4a4fqzj6wqadb',
                    'name' => 'Reviewer',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            21 =>
                array(
                    'id' => '01hw07ka6yqmnjqaq34wsf4tjj',
                    'name' => 'Assistant Manager',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            22 =>
                array(
                    'id' => '01hw07ka6zkeaqsam434810s82',
                    'name' => 'Layout Editor',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            23 =>
                array(
                    'id' => '01hw07ka70qh7vjgpgjvgbhesb',
                    'name' => 'Supervisor',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            24 =>
                array(
                    'id' => '01hw07ka72qtjqh0ahs2snxhqs',
                    'name' => 'Plagiarism Checker',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            25 =>
                array(
                    'id' => '01hw07ka7391ktf0q3gtyn2t2t',
                    'name' => 'Extyles Checker',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-21 11:45:24',
                    'updated_at' => '2024-04-21 11:45:24',
                ),
            26 =>
                array(
                    'id' => '01hw7mq6zwaq1f95pdcd4f4xvy',
                    'name' => 'Guest',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-24 08:49:24',
                    'updated_at' => '2024-04-24 08:49:41',
                ),
            27 =>
                array(
                    'id' => '01hw7mq6zwaq1f95sdfd4f47vy',
                    'name' => 'Technical Editor',
                    'guard_name' => 'web',
                    'created_at' => '2024-04-24 08:49:24',
                    'updated_at' => '2024-04-24 08:49:41',
                ),
        ));


    }
}
