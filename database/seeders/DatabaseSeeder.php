<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //        $this->call([
        //            PermissionSeeder::class,
        //            RoleSeeder::class,
        //        ]);

        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
        ]);
        $role = Role::where('name', 'super-admin')->first();
        $user->roles()->attach($role);

        $role = Role::where('name', 'admin')->first();
        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
        ]);
        $user->roles()->attach($role);
    }
}
