<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::with('subCategory')->orderBy('id','desc')->get();
        return view('attributes.index', compact('attributes'));
    }

    public function create()
    {
        $subCategories = SubCategory::where('is_active',1)->get();
        return view('attributes.create', compact('subCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sub_category_id' => 'required|exists:sub_categories,id',
            'values' => 'required|array',
        ]);

        Attribute::create([
            'sub_category_id' => $request->sub_category_id,
            'attribute_name' => $request->attribute_name,
            'values' => json_encode($request->values),
            'is_active' => $request->has('is_active') ? true : false,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('attributes.index')->with('success','Attribute added successfully');
    }

    public function edit(Attribute $attribute)
    {
        $subCategories = SubCategory::where('is_active',1)->get();
        return view('attributes.edit', compact('attribute','subCategories'));
    }

    public function update(Request $request, Attribute $attribute)
    {
        $request->validate([
            'sub_category_id' => 'required|exists:sub_categories,id',
            'values' => 'required|array',
        ]);

        $attribute->update([
            'sub_category_id' => $request->sub_category_id,
            'values' => $request->values,
            'is_active' => $request->has('is_active') ? true : false,
            'modified_by' => Auth::id(),
        ]);

        return redirect()->route('attributes.index')->with('success','Attribute updated successfully');
    }

    public function destroy(Attribute $attribute)
    {
        $attribute->delete();
        return redirect()->route('attributes.index')->with('success','Attribute deleted successfully');
    }
}
