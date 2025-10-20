<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'dashboard recent_orders',
            'dashboard statistics',
            'dashboard demographic',
        ];

        foreach ($permissions as $permission_name) {
            $permission = Permission::where('name', $permission_name)->first();
            if (! empty($permission)) {
                continue;
            }

            Permission::create(['name' => $permission_name]);
        }
    }
}
