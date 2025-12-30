<?php

namespace Database\Seeders;

use App\Models\HonorificType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HonorificTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('honorific_types')->delete();
        HonorificType::create(["id"=>"1","name" => "Common Titles","created_at"=>now(),'updated_at'=>now()]);
        HonorificType::create(["id"=>"2","name" => "Formal Titles","created_at"=>now(),'updated_at'=>now()]);
        HonorificType::create(["id"=>"3","name" => "Academic And Professional Titles","created_at"=>now(),'updated_at'=>now()]);
    }
}
