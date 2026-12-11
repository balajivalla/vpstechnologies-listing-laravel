<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure the role exists
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'web']
        );

        // 2. Create the user if not exist
        $user = User::firstOrCreate(
            ['email' => 'superadmin@photorido.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // change later
            ]
        );

        // 3. Assign role (safe even if assigned already)
        if (! $user->hasRole('super-admin')) {
            $user->assignRole('super-admin');
        }

        echo "Super Admin user created:\n";
        echo "Email: superadmin@photorido.com\n";
        echo "Password: password\n";
    }
}
