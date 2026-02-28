<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'permission.view',
            'permission.create',
            'permission.edit',
            'permission.delete',
            'module.view',
            'module.create',
            'module.edit',
            'module.delete',
            'sub-module.view',
            'sub-module.create',
            'sub-module.edit',
            'sub-module.delete',
            'management.view',
            'management.create',
            'management.edit',
            'management.delete',
            'role.view',
            'role.create',
            'role.edit',
            'role.delete',
            'sub-module-management.view',
            'sub-module-management.edit',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions($permissions);

        $staffRole = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staffRole->syncPermissions([
            'module.view',
            'sub-module.view',
            'management.view',
            'permission.view',
            'role.view',
            'sub-module-management.view',
        ]);

        $firstUser = User::query()->orderBy('id')->first();

        if ($firstUser) {
            $firstUser->assignRole('admin');
        }
    }
}
