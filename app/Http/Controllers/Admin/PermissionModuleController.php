<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermissionModule;
use Spatie\Permission\Models\Permission;

class PermissionModuleController extends Controller
{
    public function index()
    {
        $modules = PermissionModule::all();
        return view('admin.permissions.modules.index', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required',
            'name' => 'required|unique:permission_modules',
            'actions' => 'required|array'
        ]);

        // 1. Save module
        $module = PermissionModule::create([
            'label' => $request->label,
            'name' => $request->name,
            'actions' => $request->actions
        ]);

        // 2. Auto-generate permissions for Spatie
        foreach ($request->actions as $action) {
            Permission::firstOrCreate([
                'name' => "{$action} {$request->name}",
                'guard_name' => 'web'
            ]);
        }

        return back()->with('success', 'Module added successfully!');
    }
}
