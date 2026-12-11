<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Subcategory::with('category')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategories' => 'required|array',
            'subcategories.*' => 'required|string|max:255',
        ]);

        foreach ($request->subcategories as $name) {
            Subcategory::create([
                'category_id' => $request->category_id,
                'name' => $name,
            ]);
        }

        return response()->json([
            'message' => 'Subcategories added successfully'
        ], 201);
    }

    public function show(Subcategory $subcategory)
    {
        return response()->json([
            'data' => $subcategory
        ]);
    }

    public function update(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:subcategories,name,' . $subcategory->id,
        ]);

        $subcategory->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'Updated successfully'
        ]);
    }

    public function destroy(Subcategory $subcategory)
    {
        $subcategory->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }

    public function byCategory($categoryId)
    {
        $subcategories = \App\Models\Subcategory::where('category_id', $categoryId)
            ->select('id', 'name')
            ->get();

        return response()->json($subcategories);
    }
}