<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        // Fix for checkbox: if not checked, set false
        $data['is_active'] = $request->has('is_active');

        Teacher::create($data);

        return redirect()->route('teachers.index')->with('success', 'تم إضافة المعلم بنجاح!');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        // Validate the input
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean', // checkbox
        ]);

        // Handle checkbox if unchecked
        $data['is_active'] = $request->has('is_active');

        // Update the teacher
        $teacher->update($data);

        // Redirect with success message
        return redirect()->route('teachers.index')
            ->with('success', 'تم تحديث المعلم بنجاح!');
    }


    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'تم حذف المعلم بنجاح');
    }
}
