<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;

class LevelController extends Controller
{
    // Display a paginated list of levels
    public function index()
    {
        $levels = Level::orderBy('id', 'desc')->paginate(10);
        return view('levels.index', compact('levels'));
    }

    // Show the form to create a new level
    public function create()
    {
        return view('levels.create');
    }

    // Store a new level
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        // Handle checkbox (store true/false)
        $data['is_active'] = $request->has('is_active');

        Level::create($data);

        return redirect()->route('levels.index')
            ->with('success', 'تم إضافة المستوى بنجاح');
    }

    // Show a level edit form
    public function edit(Level $level)
    {
        return view('levels.edit', compact('level'));
    }

    // Update an existing level
    public function update(Request $request, Level $level)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $level->update($data);

        return redirect()->route('levels.index')
            ->with('success', 'تم تعديل المستوى بنجاح');
    }

    // Delete a level
    public function destroy(Level $level)
    {
        $level->delete();

        return redirect()->route('levels.index')
            ->with('success', 'تم حذف المستوى بنجاح');
    }
}
