<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendor = Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'web']);
        $user   = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        $user   = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        // Create Roles
        // $adminRole = Role::firstOrCreate(['name' => 'admin']);
        // $vendorRole = Role::firstOrCreate(['name' => 'vendor']);
        // $userRole = Role::firstOrCreate(['name' => 'user']);
        // $staffRole = Role::firstOrCreate(['name' => 'staff']); // 👈 Add staff role here
        
        
        /*$roles = [
            'super-admin',
            'admin',
            'state-head',
            'manager',
            'staff',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }*/

        /*$superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $admin      = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $stateHead  = Role::firstOrCreate(['name' => 'state-head', 'guard_name' => 'web']);
        $manager    = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        $staff      = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);

        // Hierarchy
        DB::table('role_hierarchy')->insert([
            ['role_id' => $admin->id,     'parent_role_id' => $superAdmin->id],
            ['role_id' => $stateHead->id, 'parent_role_id' => $admin->id],
            ['role_id' => $manager->id,   'parent_role_id' => $stateHead->id],
            ['role_id' => $staff->id,     'parent_role_id' => $manager->id],
        ]);*/

        // Create Users
        // $admin = User::firstOrCreate(
        //          ['email' => 'admin@team711394.testinator.com'],
        //          ['name' => 'Admin User','password' => Hash::make('password')]
        //         );
        // $admin->assignRole($adminRole);

        // $vendor = User::firstOrCreate(
        //           ['email' => 'vendor@team711394.testinator.com'],
        //           ['name' => 'Vendor User','password' => Hash::make('password')]
        //         );
        // $vendor->assignRole($vendorRole);

        // $vendor = User::firstOrCreate(
        //           ['email' => 'balaji.vallabhapuram2@team711394.testinator.com'],
        //           ['name' => 'Balaji Vallabhapuram','password' => Hash::make('password')]
        //         );
        // $vendor->assignRole($vendorRole);

        // $user = User::firstOrCreate(
        //         ['email' => 'user@team711394.testinator.com'],
        //         ['name' => 'Regular User','password' => Hash::make('password')]
        //         );
        // $user->assignRole($userRole);

        // $staffUser = User::firstOrCreate(
        //     ['email' => 'staff@team711394.testinator.com'],
        //     [
        //         'name' => 'Staff Member',
        //         'password' => Hash::make('password'),
        //     ]
        // );
        // // Assign staff role
        // $staffUser->assignRole('staff');

    }
}
