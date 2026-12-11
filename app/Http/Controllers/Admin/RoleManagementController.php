<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use App\Models\Role;
use Illuminate\Validation\Rule;
use App\Helpers\PermissionInheritance;

use App\Models\State;
use App\Models\City;
use App\Models\Mandal;

class RoleManagementController extends Controller
{
    public function index()
    {
        // Load entire tree (root roles are those that are not child in role_hierarchy parent_role_id)
        $roles = Role::with('children')->get();
        // We will build the tree in the view
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $states = State::orderBy('name')->get();
        return view('admin.roles.create', compact('roles', 'states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'guard_name' => ['required', Rule::in(['web','api'])],
            'parent_role_id' => 'nullable|exists:roles,id',

            'state_id' => 'required|exists:states,id',
            'city_id'  => 'required|exists:cities,id',
            'mandal_id'  => 'nullable|exists:mandals,id',
        ]);

        DB::transaction(function () use ($request) {
            $role = Role::create([
                'name' => $request->name,
                'guard_name' => $request->guard_name,
            ]);

            if ($request->parent_role_id) {
                DB::table('role_hierarchy')->insert([
                    'role_id' => $role->id,
                    'parent_role_id' => $request->parent_role_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('roles.index')->with('success', 'Role created.');
    }

    public function edit(Role $role)
    {
        $roles = Role::where('id', '!=', $role->id)->get();
        $states = State::orderBy('name')->get();
        return view('admin.roles.edit', compact('role', 'roles', 'states'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => ['required','string', Rule::unique('roles','name')->ignore($role->id)],
            'guard_name' => ['required', Rule::in(['web','api'])],
            'parent_role_id' => 'nullable|exists:roles,id',

            'state_id' => 'required|exists:states,id',
            'city_id'  => 'required|exists:cities,id',
            'mandal_id'  => 'nullable|exists:zones,id',
        ]);

        DB::transaction(function () use ($request, $role) {
            $role->update([
                'name' => $request->name,
                'guard_name' => $request->guard_name,
            ]);

            // Update parent relation
            DB::table('role_hierarchy')->where('role_id', $role->id)->delete();
            if ($request->parent_role_id) {
                DB::table('role_hierarchy')->insert([
                    'role_id' => $role->id,
                    'parent_role_id' => $request->parent_role_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('roles.index')->with('success', 'Role updated.');
    }

    public function destroy(Role $role)
    {
        DB::transaction(function () use ($role) {
            // remove hierarchy links
            DB::table('role_hierarchy')->where('role_id', $role->id)->orWhere('parent_role_id', $role->id)->delete();
            $role->delete();
        });

        return redirect()->route('roles.index')->with('success', 'Role deleted.');
    }

    public function editPermissions(Role $role)
    {
        $permissions = Permission::all();
        return view('admin.roles.permissions', compact('role', 'permissions'));
    }

    /**
     * Update permissions with options:
     * - propagate_up: if true, give perms to parents (inheritance up)
     * - propagate_down: if true, also give perms to all children (propagate down)
     */
    public function updatePermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions'   => 'nullable|array',
            'permissions.*' => 'string',
        ]);

        $newPermissions = $request->permissions ?? [];

        // Capture old permissions for audit log
        $oldPermissions = $role->permissions->pluck('name')->toArray();

        DB::transaction(function () use ($role, $newPermissions, $oldPermissions) {

            // Ensure all selected permissions exist (dynamic modules)
            foreach ($newPermissions as $perm) {
                Permission::firstOrCreate([
                    'name'       => $perm,
                    'guard_name' => $role->guard_name
                ]);
            }

            // Sync ONLY this role's permissions (not related roles)
            $role->syncPermissions($newPermissions);

            // ---- AUDIT LOG ----
            \App\Models\PermissionAuditLog::create([
                'role_id'        => $role->id,
                'changed_by'     => auth()->id(),
                'old_permissions'=> $oldPermissions,
                'new_permissions'=> $newPermissions,
            ]);
        });

        return back()->with('success', 'Permissions updated successfully.');
    }

    /**
     * AJAX reorder endpoint: expects list of objects {id,parent_id} or similar.
     * We'll accept an array 'items' where each item => ['id'=>x, 'parent_id'=>y|null]
     */
    public function ajaxReorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer|exists:roles,id',
            'items.*.parent_id' => 'nullable|integer|exists:roles,id',
        ]);

        foreach ($request->items as $item) {

            $role = Role::find($item['id']);
            $newParent = $item['parent_id'] ? Role::find($item['parent_id']) : null;

            // ❌ Prevent parent = itself
            if ($newParent && $newParent->id == $role->id) {
                return response()->json(['error' => 'Invalid hierarchy: role cannot parent itself'], 422);
            }

            // ❌ Prevent circular loop
            if ($newParent && $newParent->isDescendantOf($role->id)) {
                return response()->json(['error' => 'Invalid hierarchy: circular loop detected'], 422);
            }
        }

        // ✔ Save only after all checks pass
        DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                DB::table('role_hierarchy')->where('role_id', $item['id'])->delete();

                if ($item['parent_id']) {
                    DB::table('role_hierarchy')->insert([
                        'role_id' => $item['id'],
                        'parent_role_id' => $item['parent_id'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return response()->json(['ok' => true]);
    }

    public function ajaxSetParent(Request $request)
    {
        $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
            'parent_id' => 'nullable|integer|exists:roles,id',
        ]);

        $role = Role::find($request->role_id);
        $newParent = $request->parent_id ? Role::find($request->parent_id) : null;

        // ❌ Prevent parent = itself
        if ($newParent && $newParent->id == $role->id) {
            return response()->json(['error' => 'A role cannot be its own parent'], 422);
        }

        // ❌ Prevent circular loop
        if ($newParent && $newParent->isDescendantOf($role->id)) {
            return response()->json(['error' => 'Cannot set parent because it creates a circular hierarchy'], 422);
        }

        DB::transaction(function () use ($role, $newParent) {
            DB::table('role_hierarchy')->where('role_id', $role->id)->delete();

            if ($newParent) {
                DB::table('role_hierarchy')->insert([
                    'role_id'        => $role->id,
                    'parent_role_id' => $newParent->id,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        });

        return response()->json(['ok' => true]);
    }

    public function ajaxRemoveParent(Request $request)
    {
        $request->validate([
            'role_id' => 'required|integer|exists:roles,id',
        ]);

        DB::table('role_hierarchy')->where('role_id', $request->role_id)->delete();

        return response()->json(['ok' => true]);
    }
}