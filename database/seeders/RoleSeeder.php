<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        Role::create(['name' => 'super-admin']);
        Role::create(['name' => 'agency-admin']);
        Role::create(['name' => 'social-manager']);

        // Define generic permissions (examples)
        Permission::create(['name' => 'manage agency']);
        Permission::create(['name' => 'manage content']);

        // Assign permissions to roles
        $agencyAdmin = Role::findByName('agency-admin');
        $agencyAdmin->givePermissionTo('manage agency');

        $socialManager = Role::findByName('social-manager');
        $socialManager->givePermissionTo('manage content');
    }
}
