<?php

namespace App\Http\Controllers;

use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index()
    {
        // Eager load category to display name
        $subcategories = SubCategory::with('category')->orderBy('id', 'desc')->get();
        return view('subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        // need categories for select dropdown
        $categories = Category::orderBy('cat_name')->get();
        return view('subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cat_id' => 'required|exists:categories,id',
            'sub_cat_tag' => 'required|unique:sub_categories,sub_cat_tag',
            'sub_cat_name' => 'required|string|max:255',
        ]);

        SubCategory::create([
            'cat_id' => $request->cat_id,
            'sub_cat_tag' => $request->sub_cat_tag,
            'sub_cat_name' => $request->sub_cat_name,
            'sub_cat_desc' => $request->sub_cat_desc,
            'is_home_render' => $request->has('is_home_render') ? true : false,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('subcategories.index')->with('success', 'Sub-category added successfully.');
    }

    public function show(SubCategory $subcategory)
    {
        // optional: show detail view
        return view('subcategories.show', compact('subcategory'));
    }

    public function edit(SubCategory $subcategory)
    {
        $categories = Category::orderBy('cat_name')->get();
        return view('subcategories.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, SubCategory $subcategory)
    {
        $request->validate([
            'cat_id' => 'required|exists:categories,id',
            'sub_cat_tag' => 'required|unique:sub_categories,sub_cat_tag,' . $subcategory->id,
            'sub_cat_name' => 'required|string|max:255',
        ]);

        $subcategory->update([
            'cat_id' => $request->cat_id,
            'sub_cat_tag' => $request->sub_cat_tag,
            'sub_cat_name' => $request->sub_cat_name,
            'sub_cat_desc' => $request->sub_cat_desc,
            'is_home_render' => $request->has('is_home_render') ? true : false,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('subcategories.index')->with('success', 'Sub-category updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $subcategory = SubCategory::findOrFail($id);
        $subcategory->delete();

        // If ajax request, return JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Sub-category deleted']);
        }

        return redirect()->route('subcategories.index')->with('success', 'Sub-category deleted successfully.');
    }
}
