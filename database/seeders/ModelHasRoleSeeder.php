<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ModelHasRoleSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('model_has_roles')->delete();

        \DB::table('model_has_roles')->insert(array (
            0 =>
            array (
                'role_id' => '01hw07ka672c8ysrvbr5qaxsx6',
                'model_type' => 'App\\Models\\Admin',
                'model_id' => '01hqmzcaxt94twhvp8bgqvg367',
            ),
            1 =>
            array (
                'role_id' => '01hw07ka6dwg4tc3fxtwjnp6fk',
                'model_type' => 'App\\Models\\User',
                'model_id' => '01hw07kfvgcb5z9fpycgsj8y5a',
            ),
            2 =>
            array (
                'role_id' => '01hw07ka6bekz1gdve1j4kg1gt',
                'model_type' => 'App\\Models\\Admin',
                'model_id' => '01hw07kgwbjfk519xmsp37r4p1',
            ),
            3 =>
            array (
                'role_id' => '01hw07ka6c2xqeaseb2dj8vyex',
                'model_type' => 'App\\Models\\User',
                'model_id' => '01hw07kqnyd84fsg6pqa7wm513',
            ),
            4 =>
            array (
                'role_id' => '01hw07ka6gz8r2naa641ak18rj',
                'model_type' => 'App\\Models\\User',
                'model_id' => '01hw07kqnyd84fsg6pqa7wm513',
            ),
            5 =>
            array (
                'role_id' => '01hw07ka6xgyx4a4fqzj6wqad9',
                'model_type' => 'App\\Models\\User',
                'model_id' => '01hw2hczrabke2y4hcq9t31sqe',
            ),
            6 =>
            array (
                'role_id' => '01hw07ka6gz8r2naa641ak18rj',
                'model_type' => 'App\\Models\\User',
                'model_id' => '01hw7ksbe9zdyrxpytdpgpatwq',
            ),
            7 =>
            array (
                'role_id' => '01hw07ka6q4cz51y82fxh1eg81',
                'model_type' => 'App\\Models\\User',
                'model_id' => '01hw7pp7a6smsx44e5se2w2d6w',
            ),
        ));


    }
}
