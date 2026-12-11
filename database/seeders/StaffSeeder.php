<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure the role exists
        $staffRole = Role::firstOrCreate(
            ['name' => 'staff', 'guard_name' => 'web']
        );

        // 2. Create the user if not exist
        $user = User::firstOrCreate(
            ['email' => 'staff@photorido.com'],
            [
                'name' => 'Staff Member',
                'password' => Hash::make('password'), // change later
            ]
        );

        // 3. Assign role (safe even if assigned already)
        if (! $user->hasRole('staff')) {
            $user->assignRole('staff');
        }

        echo "Staff user created:\n";
        echo "Email: staff@photorido.com\n";
        echo "Password: password\n";
    }
}
