<?php

namespace App\Http\Controllers;

use App\Models\Occasion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OccasionController extends Controller
{
    public function index()
    {
        $occasions = Occasion::orderBy('id', 'desc')->get();
        return view('occasions.index', compact('occasions'));
    }

    public function create()
    {
        return view('occasions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'occasion_tag' => 'required|unique:occasions,occasion_tag',
            'occasion_name' => 'required|string|max:255',
        ]);

        Occasion::create([
            'occasion_tag' => $request->occasion_tag,
            'occasion_name' => $request->occasion_name,
            'occasion_description' => $request->occasion_description,
            'is_active' => $request->has('is_active') ? true : false,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('occasions.index')->with('success', 'Occasion created successfully.');
    }

    public function show(Occasion $occasion)
    {
        return view('occasions.show', compact('occasion'));
    }

    public function edit(Occasion $occasion)
    {
        return view('occasions.edit', compact('occasion'));
    }

    public function update(Request $request, Occasion $occasion)
    {
        $request->validate([
            'occasion_tag' => 'required|unique:occasions,occasion_tag,' . $occasion->id,
            'occasion_name' => 'required|string|max:255',
        ]);

        $occasion->update([
            'occasion_tag' => $request->occasion_tag,
            'occasion_name' => $request->occasion_name,
            'occasion_description' => $request->occasion_description,
            'is_active' => $request->has('is_active') ? true : false,
            'modified_by' => Auth::id(),
        ]);

        return redirect()->route('occasions.index')->with('success', 'Occasion updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $occasion = Occasion::findOrFail($id);
        $occasion->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Occasion deleted']);
        }

        return redirect()->route('occasions.index')->with('success', 'Occasion deleted successfully.');
    }
}
