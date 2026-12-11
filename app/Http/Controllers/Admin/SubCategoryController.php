<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->get();
        //dd(auth()->guard('admin')->check());
        //$layout = auth()->guard('admin')->check() ? 'admin-layout' : 'staff-layout';
        //return view('admin.subcategories.index', compact('subcategories', 'layout'));
        $user = Auth::user();
        if($user->hasRole('super-admin') || $user->hasRole('admin')){
            return view('admin.subcategories.index', compact('subcategories'));
        }elseif($user->hasRole('staff')){
            return view('staff.subcategories.index', compact('subcategories'));
        }else{
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/');
        }
    }

    public function create()
    {
        $categories = Category::all();
        //$layout = auth()->guard('admin')->check() ? 'admin-layout' : 'staff-layout';
        //return view('admin.subcategories.create', compact('categories', 'layout'));
        $user = Auth::user();
        if($user->hasRole('super-admin') || $user->hasRole('admin')){
            return view('admin.subcategories.create', compact('categories'));
        }elseif($user->hasRole('staff')){
            return view('staff.subcategories.create', compact('categories'));
        }else{
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategories.*' => 'required|string|max:255',
        ]);

        foreach ($request->subcategories as $name) {
            Subcategory::create([
                'category_id' => $request->category_id,
                'name' => $name
            ]);
        }

        return redirect()->back()->with('success', 'Subcategories added successfully!');
    }

    public function edit(SubCategory $subcategory)
    {
        //$layout = auth()->guard('admin')->check() ? 'admin-layout' : 'staff-layout';
        //return view('admin.subcategories.edit', compact('subcategory', 'layout'));
        $user = Auth::user();
        if($user->hasRole('super-admin') || $user->hasRole('admin')){
            return view('admin.subcategories.edit', compact('subcategory'));
        }elseif($user->hasRole('staff')){
            return view('staff.subcategories.edit', compact('subcategory'));
        }else{
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/');
        }
    }

    public function update(Request $request, SubCategory $subcategory)
    {
        $request->validate([
            'name' => 'required|unique:subcategories,name,' . $subcategory->id,
        ]);

        $subcategory->update($request->only('name'));

        return redirect()->route('subcategories.index')->with('success', 'Category updated.');
    }

    public function destroy(SubCategory $subcategory)
    {
        $subcategory->delete();
        return redirect()->route('subcategories.index')->with('success', 'Category deleted.');
    }
}