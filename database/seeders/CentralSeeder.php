<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CentralSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder0::class);
        $this->call(HonorificTypeSeeder::class);
        $this->call(HonorificSeeder::class);
        $this->call(CountrySeeder::class);
        $this->call(StateTypeSeeder::class);
        $this->call(StateSeeder::class);
        $this->call(CitySeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(DocumentExtensionSeeder::class);
        $this->call(DocumentTypeSeederCentral::class);
    }
}
