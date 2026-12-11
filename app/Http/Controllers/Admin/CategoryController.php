<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'role:admin|staff']);
    // }

    public function index()
    {
        //dd("Hello");
        $categories = Category::latest()->get();
        //$layout = auth()->guard('admin')->check() ? 'admin-layout' : 'staff-layout';
        //return view('admin.categories.index', compact('categories', 'layout'));
        $user = Auth::user();
        //dd($user->getRoleNames());
        if($user->hasRole('super-admin') || $user->hasRole('admin')){
            return view('admin.categories.index', compact('categories'));
        }elseif($user->hasRole('staff')){
            return view('staff.categories.index', compact('categories'));
        }else{
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/');
        }
        
    }

    public function create()
    {
        //$layout = auth()->guard('admin')->check() ? 'admin-layout' : 'staff-layout';
        //return view('admin.categories.create', compact('layout'));
        $user = Auth::user();
        if($user->hasRole('super-admin') || $user->hasRole('admin')){
            return view('admin.categories.create');
        } elseif($user->hasRole('staff')){
            return view('staff.categories.create');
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
            'name' => 'required|unique:categories,name|max:255',
        ]);

        Category::create($request->only('name'));

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        //$layout = auth()->guard('admin')->check() ? 'admin-layout' : 'staff-layout';
        //return view('admin.categories.edit', compact('category', 'layout'));
        $user = Auth::user();
        if($user->hasRole('super-admin') || $user->hasRole('admin')){
            return view('admin.categories.edit', compact('category'));
        } elseif($user->hasRole('staff')){
            return view('staff.categories.edit', compact('category'));
        }else{
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect('/');
        }
        //return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id,
        ]);

        $category->update($request->only('name'));

        return redirect()->route('categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }

    public function getSubcategories($categoryId)
    {
        $subcategories = \App\Models\Subcategory::where('category_id', $categoryId)->get();

        return response()->json($subcategories);
    }
}
