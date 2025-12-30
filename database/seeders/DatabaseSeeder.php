<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(HeroiconSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(RoleHasPermissionSeeder::class);
        $this->call(HonorificTypeSeeder::class);
        $this->call(HonorificSeeder::class);
        $this->call(CountrySeeder::class);
        $this->call(StateTypeSeeder::class);
        $this->call(StateSeeder::class);
        $this->call(CitySeeder::class);
        $this->call(AdminSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(TaskStatusSeeder::class);
        $this->call(OrganizationTypeSeeder::class);
        $this->call(OrganizationSeeder::class);

        $this->call(ManuscriptTypeSeeder::class);

        $this->call(ManuscriptAbstractSubHeadingTypeSeeder::class);
        $this->call(ManuscriptAbstractSubHeadingSeeder::class);
        $this->call(DepartmentTypesSeeder::class);
        $this->call(DepartmentDataSeeder::class);
        $this->call(DepartmentDataSpecialitiesSeeder::class);
        $this->call(DepartmentDataSubSpecialitySeeder::class);
        $this->call(DocumentExtensionSeeder::class);
        $this->call(DocumentTypeSeeder::class);
        $this->call(ManuscriptTypeHasDocumentTypeSeeder::class);
        $this->call(ManuscriptProgressTypeCategoryGroupSeeder::class);
        $this->call(ManuscriptProgressTypeCategorySeeder::class);
        $this->call(ManuscriptProgressTypeSeeder::class);
        $this->call(ManuscriptProgressSchemaSeeder::class);

    }
}
