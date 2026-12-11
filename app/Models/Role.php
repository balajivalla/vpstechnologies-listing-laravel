<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class Role extends SpatieRole
{
    use HasFactory;

    /**
     * ===============
     * ROLE HIERARCHY
     * ===============
     *
     * Using role_hierarchy pivot table:
     * role_id → child role
     * parent_role_id → parent role
     */

    // Child roles (roles under this role)
    public function children(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_hierarchy',
            'parent_role_id',
            'role_id'
        );
    }

    // Parent roles (roles above this role)
    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'role_hierarchy',
            'role_id',
            'parent_role_id'
        );
    }

    /**
     * Recursively fetch all ancestors (parent roles)
     */
    public function getAllParents()
    {
        $parents = collect();

        foreach ($this->parents as $parent) {
            $parents->push($parent);
            $parents = $parents->merge($parent->getAllParents());
        }

        return $parents;
    }

    /**
     * Recursively fetch all children
     */
    public function getAllChildren()
    {
        $children = collect();

        foreach ($this->children as $child) {
            $children->push($child);
            $children = $children->merge($child->getAllChildren());
        }

        return $children;
    }

    /**
     * Assign parent role dynamically
     */
    public function setParent($parentRoleId)
    {
        DB::table('role_hierarchy')->insert([
            'role_id'        => $this->id,
            'parent_role_id' => $parentRoleId,
        ]);
    }

    /**
     * Helpers for unified permission checks (WEB + API)
     */
    public function getDefaultGuardName(): string
    {
        return 'web'; // universal guard for checking permissions
    }

    public function isDescendantOf($roleId): bool
    {
        // Get direct parents
        $parents = DB::table('role_hierarchy')
            ->where('role_id', $this->id)
            ->pluck('parent_role_id')
            ->filter();

        foreach ($parents as $parentId) {
            if ($parentId == $roleId) {
                return true;
            }

            $parent = Role::find($parentId);
            if ($parent && $parent->isDescendantOf($roleId)) {
                return true;
            }
        }

        return false;
    }
}