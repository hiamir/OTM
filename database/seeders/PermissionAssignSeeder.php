<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PermissionAssignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::where('name', 'Manager')->first();

        $permissions = [
            'can-access BoardGroup',
            'view BoardGroup',
            'create BoardGroup',
            'update BoardGroup',
            'delete BoardGroup',
            'restore BoardGroup',
            'force-delete BoardGroup',
        ];

// Ensure all permissions exist
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => 'web'],
                ['id' => strtolower(Str::ulid()->toBase32()), 'model_name' => 'BoardGroup']
            );
        }

// Assign multiple permissions without removing existing ones
        $role->givePermissionTo($permissions);
    }
    function ulids(): string
    {
        usleep(rand(5000, 10000)); // Introduce slight delay to reduce sequential ULIDs
        $ulid = Str::ulid()->toBase32();
        return strtolower(substr($ulid, 0, 100) . str_shuffle(substr($ulid, 100)));
    }
}
