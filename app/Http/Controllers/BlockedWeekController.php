<?php

namespace App\Http\Controllers;

use App\Models\BlockedWeek;
use App\Models\Teacher;
use Illuminate\Http\Request;

class BlockedWeekController extends Controller
{
    public function index()
    {
        $blockedWeeks = BlockedWeek::with(['activeTeachers', 'reserveTeachers'])
            ->orderBy('start_date', 'desc')
            ->paginate(10);

        return view('blocked-weeks.index', compact('blockedWeeks'));
    }

    public function create()
    {
        $teachers = Teacher::orderBy('name')->get();
        return view('blocked-weeks.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'active_teachers' => 'required|array|min:1',
            'active_teachers.*' => 'exists:teachers,id',
            'reserve_teachers' => 'nullable|array',
            'reserve_teachers.*' => 'exists:teachers,id',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $blockedWeek = BlockedWeek::create($validated);

        $blockedWeek->activeTeachers()->attach($request->active_teachers);

        if ($request->reserve_teachers) {
            foreach ($request->reserve_teachers as $index => $teacherId) {
                if (!empty($teacherId)) {
                    $blockedWeek->reserveTeachers()->attach($teacherId, ['priority' => $index + 1]);
                }
            }
        }

        return redirect()->route('blocked-weeks.index')->with('success', 'تم إضافة الأسبوع المحجوز بنجاح');
    }

    public function edit(BlockedWeek $blockedWeek)
    {
        $teachers = Teacher::orderBy('name')->get();
        $blockedWeek->load(['activeTeachers', 'reserveTeachers']);
        return view('blocked-weeks.edit', compact('blockedWeek', 'teachers'));
    }

    public function update(Request $request, BlockedWeek $blockedWeek)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'active_teachers' => 'required|array|min:1',
            'active_teachers.*' => 'exists:teachers,id',
            'reserve_teachers' => 'nullable|array',
            'reserve_teachers.*' => 'exists:teachers,id',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $blockedWeek->update($validated);
        $blockedWeek->activeTeachers()->sync($request->active_teachers);

        $reserveTeachers = [];
        if ($request->reserve_teachers) {
            foreach ($request->reserve_teachers as $index => $teacherId) {
                if (!empty($teacherId)) {
                    $reserveTeachers[$teacherId] = ['priority' => $index + 1];
                }
            }
        }
        $blockedWeek->reserveTeachers()->sync($reserveTeachers);

        return redirect()->route('blocked-weeks.index')->with('success', 'تم تحديث الأسبوع المحجوز بنجاح');
    }

    public function destroy(BlockedWeek $blockedWeek)
    {
        $blockedWeek->delete();
        return redirect()->route('blocked-weeks.index')->with('success', 'تم حذف الأسبوع المحجوز بنجاح');
    }
    public function show(BlockedWeek $blockedWeek)
    {
        $blockedWeek->load(['activeTeachers', 'reserveTeachers']);
        return view('blocked-weeks.show', compact('blockedWeek'));
    }
}
