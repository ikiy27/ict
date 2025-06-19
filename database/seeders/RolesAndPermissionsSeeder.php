<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Create roles
        $admin = Role::create(['id' => '1', 'name' => 'admin']);
        $editor = Role::create(['id' => '2', 'name' => 'editor']);
        $user = Role::create(['id' => '3', 'name' => 'user']);

        // Create permissions
         $permissions = [
            'admin', 
            'create', 
            'view', 
            'edit', 
            'delete'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $admin->givePermissionTo(Permission::all()); // Super Admin has all permissions
        $editor->givePermissionTo(['create', 'view', 'edit', 'delete']); // Admin can create, view, edit, and delete
        $user->givePermissionTo(['create', 'view', 'edit']); // Editor can create, view, and edit
    }
}
