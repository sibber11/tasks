<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super-admin' => '*',
            'admin' => [],
        ];

        $permissions = Permission::all();

        foreach ($roles as $role_name => $permission_names) {
            $role = Role::where('name', $role_name)->first();
            if (empty($role)) {
                $role = Role::create(['name' => $role_name]);
            }
            // check if all permissions are needed
            if (is_string($permission_names) && $permission_names == '*') {
                $rolePermissions = $permissions->pluck('id');
            } else {
                // get filtered permissions
                $rolePermissions = $permissions->whereIn('name', $permission_names)->pluck('id');
            }

            if (count($rolePermissions) > 0) {
                $role->permissions()->attach($rolePermissions);
            }
        }
    }
}
