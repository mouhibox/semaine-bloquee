<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::latest()->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'uid' => 'required|string|max:50|unique:teachers,uid',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        Teacher::create($validated);

        return redirect()->route('teachers.index')
            ->with('success', 'تم إضافة الأستاذ بنجاح');
    }

    public function show(Teacher $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'uid' => 'required|string|max:50|unique:teachers,uid,' . $teacher->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        $teacher->update($validated);

        return redirect()->route('teachers.index')
            ->with('success', 'تم تحديث الأستاذ بنجاح');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'تم حذف الأستاذ بنجاح');
    }
}
