<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    /**
     * Seed roles, permissions, and default user accounts.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $viewProducts = Permission::firstOrCreate(['name' => 'view products']);
        $createProducts = Permission::firstOrCreate(['name' => 'create products']);
        $editProducts = Permission::firstOrCreate(['name' => 'edit products']);
        $deleteProducts = Permission::firstOrCreate(['name' => 'delete products']);

        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->syncPermissions([$viewProducts]);

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions([$viewProducts, $createProducts, $editProducts, $deleteProducts]);

        $users = [
            [
                'username' => env('SEED_USER_USERNAME') ?: 'admin',
                'name' => env('SEED_USER_NAME') ?: 'Admin User',
                'password' => env('SEED_USER_PASSWORD') ?: 'password',
                'role' => 'admin',
            ],
            [
                'username' => 'superadmin',
                'name' => 'Super Admin',
                'password' => 'password',
                'role' => 'admin',
            ],
            [
                'username' => 'user',
                'name' => 'Normal User',
                'password' => 'password',
                'role' => 'user',
            ],
        ];

        foreach ($users as $user) {
            $userModel = User::updateOrCreate(
                ['username' => $user['username']],
                [
                    'name' => $user['name'],
                    'password' => $user['password'],
                ],
            );

            $userModel->syncRoles([$user['role']]);
        }
    }
}
