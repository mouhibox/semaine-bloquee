<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Level;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with(['level', 'teacher'])->latest()->paginate(10);
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        $levels = Level::where('is_active', true)->get();
        $teachers = Teacher::where('is_active', true)->get();
        return view('subjects.create', compact('levels', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code',
            'description' => 'nullable|string',
            'hours' => 'required|integer|min:0',
            'level_id' => 'required|exists:levels,id',
            'teacher_id' => 'required|exists:teachers,id',
            'is_active' => 'boolean'
        ]);

        Subject::create($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'تم إضافة المادة بنجاح');
    }

    public function show(Subject $subject)
    {
        $subject->load(['level', 'teacher']);
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        $levels = Level::where('is_active', true)->get();
        $teachers = Teacher::where('is_active', true)->get();
        return view('subjects.edit', compact('subject', 'levels', 'teachers'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code,' . $subject->id,
            'description' => 'nullable|string',
            'hours' => 'required|integer|min:0',
            'level_id' => 'required|exists:levels,id',
            'teacher_id' => 'required|exists:teachers,id',
            'is_active' => 'boolean'
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'تم تحديث المادة بنجاح');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'تم حذف المادة بنجاح');
    }
}
