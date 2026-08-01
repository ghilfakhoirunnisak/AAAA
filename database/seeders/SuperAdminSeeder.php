<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create or retrieve Super-Admin user
        $user = User::firstOrCreate(
            ['email' => 'superadmin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Ensure Super-Admin role exists
        $role = Role::firstOrCreate(['name' => 'Super-Admin', 'guard_name' => 'web']);

        // 3. Assign all permissions to the Super-Admin role
        $permissions = Permission::all();
        $role->syncPermissions($permissions);

        // 4. Assign role to the user
        $user->assignRole($role);
    }
}
