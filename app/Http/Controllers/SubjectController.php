<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Level;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with(['teacher', 'level'])->paginate(10);
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        $teachers = Teacher::where('is_active', true)->get();
        $levels = Level::where('is_active', true)->get();

        return view('subjects.create', compact('teachers', 'levels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code',
            'description' => 'nullable|string',
            'hours' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'teacher_id' => 'required|exists:teachers,id',
            'level_id' => 'required|exists:levels,id',
        ]);

        Subject::create($data);

        return redirect()->route('subjects.index')->with('success', 'تم إنشاء المادة بنجاح');
    }

    public function edit(Subject $subject)
    {
        $teachers = Teacher::where('is_active', true)->get();
        $levels = Level::where('is_active', true)->get();

        return view('subjects.edit', compact('subject', 'teachers', 'levels'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code,' . $subject->id,
            'description' => 'nullable|string',
            'hours' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'teacher_id' => 'required|exists:teachers,id',
            'level_id' => 'required|exists:levels,id',
        ]);

        $subject->update($data);

        return redirect()->route('subjects.index')->with('success', 'تم تحديث المادة بنجاح');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'تم حذف المادة بنجاح');
    }
}
