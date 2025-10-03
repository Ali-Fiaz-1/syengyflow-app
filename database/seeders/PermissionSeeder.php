<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // User Permissions
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',

            // Product Permissions
            'product-list',
            'product-create',
            'product-edit',
            'product-delete',

            // Role Permissions
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',

            // Salary Slip Permissions
            'view-slip',
            'create-slip',
            'edit-slip',
            'delete-slip',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }
    }
}
