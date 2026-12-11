<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Helpers\PermissionModules;
use Spatie\Permission\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        /*$modules = PermissionModules::modules();

        foreach ($modules as $module => $permissions) {
            foreach ($permissions as $perm) {
                Permission::firstOrCreate([
                    'name' => $perm,
                    'guard_name' => 'web',
                ]);
            }
        }

        // Assign permissions based on role hierarchy
        $this->assignPermissions();*/
    }

    private function assignPermissions()
    {
        $roles = Role::all();
        $modules = PermissionModules::modules();

        foreach ($roles as $role) {

            // SUPER ADMIN gets everything
            if ($role->name === 'super-admin') {
                $role->syncPermissions(Permission::all());
                continue;
            }

            // ADMIN gets all except high-level operations
            if ($role->name === 'admin') {
                $allowed = array_merge(
                    $modules['listings'],
                    $modules['categories'],
                    $modules['subcategories'],
                    $modules['vendor availability'],
                    $modules['business hours'],
                );

                $role->syncPermissions($allowed);
                continue;
            }

            // STATE HEAD
            if ($role->name === 'state-head') {
                $role->syncPermissions([
                    'view listings',
                    'approve listings',
                    'reject listings',

                    'view vendor availability',
                    'edit vendor availability',
                ]);
                continue;
            }

            // MANAGER
            if ($role->name === 'manager') {
                $role->syncPermissions([
                    'view listings',
                    'edit listings',

                    'view vendor availability',
                    'edit vendor availability',
                ]);
                continue;
            }

            // STAFF
            if ($role->name === 'staff') {
                $role->syncPermissions([
                    'view listings',
                    'create listings',
                    'edit listings',

                    'view vendor availability',
                ]);
                continue;
            }
        }
    }
}