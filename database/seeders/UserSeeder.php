<?php

namespace Database\Seeders;

use App\Models\User;
use App\Traits\Helper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->delete();
        $user = User::create([
            'id' => '01hw07kfvgcb5z9fpycgsj8y5a',
            'identifier'=>100000,
            'honorific_id' => 2,
            'user_name' => 'user-100000',
            'first_name' => 'Amir',
            'last_name' => 'Hussain',
            'email' => 'amirhussain@outlook.com',
            'password' => '$2y$12$3/zCaAEKbsJQEmA.ht1zW.WFAIy5nBivoJqCwWDZgSZFbrxDfuZBu',
            'avatar_url' => NULL,
            'country_id' => 166,
            'state_id' => NULL,
            'city_id' => NULL,
            'email_verified_at' => now(),
            'remember_token' => NULL,
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => NULL,
            ]);
        $user->assignRole('Super User');
    }
}
