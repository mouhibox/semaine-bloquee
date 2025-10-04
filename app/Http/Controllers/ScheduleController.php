<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\BlockedWeek;
use App\Models\Level;
use App\Models\Teacher;
use App\Models\Room;
use App\Models\Subject;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // Display all schedules
    public function index()
    {
        $schedules = Schedule::with(['blockedWeek', 'level', 'subject', 'teacher', 'reserveTeacher', 'room'])
            ->orderBy('start_time')
            ->paginate(10);

        return view('schedules.index', compact('schedules'));
    }

    // Show form to create a new schedule
    public function create()
    {
        $blockedWeeks = BlockedWeek::all();
        $levels = Level::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $rooms = Room::all();

        return view('schedules.create', compact('blockedWeeks', 'levels', 'teachers', 'subjects', 'rooms'));
    }

    // Store a new schedule
    public function store(Request $request)
    {
        $validated = $request->validate([
            'blocked_week_id' => 'required|exists:blocked_weeks,id',
            'level_id' => 'required|exists:levels,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'reserve_teacher_id' => 'nullable|exists:teachers,id',
            'room_id' => 'required|exists:rooms,id',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        Schedule::create($validated);

        return redirect()->route('schedules.index')->with('success', 'تم إنشاء الجدول بنجاح.');
    }
    public function print()
    {
        $schedules = Schedule::with(['level', 'subject', 'teacher', 'room'])->get();
        return view('schedules.print', compact('schedules'));
    }

    // Show form to edit a schedule
    public function edit(Schedule $schedule)
    {
        $blockedWeeks = BlockedWeek::all();
        $levels = Level::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $rooms = Room::all();

        return view('schedules.edit', compact('schedule', 'blockedWeeks', 'levels', 'teachers', 'subjects', 'rooms'));
    }

    // Update a schedule
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'blocked_week_id' => 'required|exists:blocked_weeks,id',
            'level_id' => 'required|exists:levels,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'reserve_teacher_id' => 'nullable|exists:teachers,id',
            'room_id' => 'required|exists:rooms,id',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $schedule->update($validated);

        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully.');
    }

    // Delete a schedule
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Schedule deleted successfully.');
    }
}
