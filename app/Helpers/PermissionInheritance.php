<?php

namespace App\Helpers;

//use Spatie\Permission\Models\Role;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class PermissionInheritance
{
    /**
     * Give this role's permissions to parent roles recursively (inherit up).
     */
    /*public static function inheritUp(Role $role)
    {
        $permissions = $role->permissions->pluck('name')->toArray();

        // find direct parents
        $parentIds = DB::table('role_hierarchy')->where('role_id', $role->id)->pluck('parent_role_id')->filter()->unique();

        foreach ($parentIds as $pid) {
            $parent = Role::find($pid);
            if ($parent) {
                $parent->givePermissionTo($permissions);
                // recursive
                self::inheritUp($parent);
            }
        }
    }*/

    /**
     * Propagate this role's permissions to all descendants (downwards).
     */
    /*public static function propagateDown(Role $role)
    {
        $permissions = $role->permissions->pluck('name')->toArray();

        // find direct children
        $childIds = DB::table('role_hierarchy')->where('parent_role_id', $role->id)->pluck('role_id')->filter()->unique();

        foreach ($childIds as $cid) {
            $child = Role::find($cid);
            if ($child) {
                $child->givePermissionTo($permissions);
                // recursive
                self::propagateDown($child);
            }
        }
    }*/
}