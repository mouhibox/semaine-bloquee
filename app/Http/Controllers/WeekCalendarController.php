<?php

namespace App\Http\Controllers;

use App\Models\WeekCalendar;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Level;
use App\Models\Room;
use Illuminate\Http\Request;

class WeekCalendarController extends Controller
{
    public function index()
    {
        $weekCalendars = WeekCalendar::with(['teacher', 'subject', 'level', 'room'])
            ->latest()
            ->paginate(10);

        return view('week-calendars.index', compact('weekCalendars'));
    }

    public function create()
    {
        $teachers = Teacher::where('is_active', true)->get();
        $subjects = Subject::where('is_active', true)->get();
        $levels   = Level::where('is_active', true)->get();
        $rooms    = Room::where('is_active', true)->get();

        return view('week-calendars.create', compact('teachers', 'subjects', 'levels', 'rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'is_active'  => 'boolean',
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
            'level_id'   => 'required|exists:levels,id',
            'room_id'    => 'required|exists:rooms,id',
        ]);

        WeekCalendar::create($validated);

        return redirect()->route('week-calendars.index')
            ->with('success', 'تم إضافة الرزنامة بنجاح');
    }

    public function edit(WeekCalendar $weekCalendar)
    {
        $teachers = Teacher::where('is_active', true)->get();
        $subjects = Subject::where('is_active', true)->get();
        $levels   = Level::where('is_active', true)->get();
        $rooms    = Room::where('is_active', true)->get();

        return view('week-calendars.edit', compact('weekCalendar', 'teachers', 'subjects', 'levels', 'rooms'));
    }

    public function update(Request $request, WeekCalendar $weekCalendar)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'is_active'  => 'boolean',
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
            'level_id'   => 'required|exists:levels,id',
            'room_id'    => 'required|exists:rooms,id',
        ]);

        $weekCalendar->update($validated);

        return redirect()->route('week-calendars.index')
            ->with('success', 'تم تحديث الرزنامة بنجاح');
    }

    public function destroy(WeekCalendar $weekCalendar)
    {
        $weekCalendar->delete();

        return redirect()->route('week-calendars.index')
            ->with('success', 'تم حذف الرزنامة بنجاح');
    }
}
