<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WebsiteMetricSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('metrics')->insert([
            ['name' => 'Impact Factor (JCR)', 'value' => 1.265, 'unit' => null],
            ['name' => 'Sitescore (Powered by Scopus)', 'value' => 3.1, 'unit' => null],
            ['name' => 'Acceptance Rate', 'value' => 20, 'unit' => '%'],
            ['name' => 'Avg. time from submission to first decision', 'value' => 14, 'unit' => 'days'],
            ['name' => 'Avg. time from submission to post-review', 'value' => 45, 'unit' => 'days'],
            ['name' => 'Avg. time from acceptance to online publication', 'value' => 15, 'unit' => 'days'],
        ]);
    }
}
