<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TaskStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('task_statuses')->delete();

        DB::table('task_statuses')->insert(array (
            0 =>
                array (
                    'id' => 1,
                    'name' => 'New',
                    'slug'=>Str::slug('New','-'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ),
            1 =>
                array (
                    'id' => 2,
                    'name' => 'In-Progress',
	                'slug'=>Str::slug('In-Progress','-'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ),
            2 =>
                array (
                    'id' => 3,
                    'name' => 'Completed',
	                'slug'=>Str::slug('Completed','-'),
                    'created_at' => now(),
                    'updated_at' => now(),
                )
        ));
    }
}
