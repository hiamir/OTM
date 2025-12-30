<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManuscriptProgressSchemaSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('manuscript_progress_schemas')->delete();

        \DB::table('manuscript_progress_schemas')->insert(array (
            0 =>
            array (
//                'id' => 1,
//                'name' => 'OMJ Schema 1',
//                'journal_id'=>'',
//                'progress' => '[{"name": "1", "role_id": ["01hw07ka6q4cz51y82fxh1eg81"]}, {"name": "2", "role_id": ["01hw07ka6hzg0js744hwf1r257", "01hw07ka6kn3axjrb7r29t7kx1"]}, {"name": "3", "role_id": ["01hw07ka6nek9q2xksqqm7fx72"]}, {"name": "15", "role_id": ["01hw07ka72qtjqh0ahs2snxhqs"]}, {"name": "10", "role_id": ["01hw07ka7391ktf0q3gtyn2t2t"]}, {"name": "4", "role_id": ["01hw07ka6xgyx4a4fqzj6wqadb"]}, {"name": "5", "role_id": ["01hw07ka6nek9q2xksqqm7fx72"]}, {"name": "6", "role_id": ["01hw07ka6p202d2ywsea8m9hg0"]}, {"name": "7", "role_id": ["01hw07ka6zkeaqsam434810s82"]}, {"name": "8", "role_id": ["01hw07ka6wbdqq1s1jemrqjvqy"]}, {"name": "9", "role_id": ["01hw07ka6xgyx4a4fqzj6wqad9"]}, {"name": "11", "role_id": ["01hw07ka6nek9q2xksqqm7fx72"]}, {"name": "14", "role_id": ["01hw07ka6q4cz51y82fxh1eg81"]}, {"name": "12", "role_id": ["01hw07ka6r9gt2jjs7w9ffggh9"]}, {"name": "13", "role_id": ["01hw07ka6yqmnjqaq34wsf4tjj"]}]',
//                'created_at' => '2024-04-28 15:04:25',
//                'updated_at' => '2024-04-28 11:21:15',
            ),
        ));


    }
}
