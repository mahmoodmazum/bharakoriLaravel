<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{

public function index()
{
    // Get all categories, order by latest
    $categories = Category::orderBy('id', 'desc')->get();

    // Pass to Blade
    return view('categories.index', compact('categories'));
}


    public function getCategories()
    {
        $categories = Category::all();
        return response()->json(['data' => $categories]);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cat_tag' => 'required|unique:categories,cat_tag',
            'cat_name' => 'required|string|max:255',
        ]);

        Category::create([
            'cat_tag' => $request->cat_tag,
            'cat_name' => $request->cat_name,
            'cat_description' => $request->cat_description,
            'is_active' => $request->has('is_active') ? true : false,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category added successfully.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'cat_tag' => 'required|unique:categories,cat_tag,' . $category->id,
            'cat_name' => 'required|string|max:255',
        ]);

        $category->update([
            'cat_tag' => $request->cat_tag,
            'cat_name' => $request->cat_name,
            'cat_description' => $request->cat_description,
            'is_active' => $request->has('is_active') ? true : false,
            'modified_by' => Auth::id(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

   public function destroy($id)
{
    $category = Category::findOrFail($id);
    $category->delete();
    return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
}

}
