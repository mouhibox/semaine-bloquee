<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Teacher;
use App\Models\Room;
use App\Models\Subject;
use App\Models\WeekCalendar;

class DashboardController extends Controller
{
    public function index()
    {
        $levels = [
            'total' => Level::count(),
            'active' => Level::where('is_active', true)->count(),
            'inactive' => Level::where('is_active', false)->count(),
        ];

        $teachers = [
            'total' => Teacher::count(),
            'active' => Teacher::where('is_active', true)->count(),
            'inactive' => Teacher::where('is_active', false)->count(),
        ];

        $rooms = [
            'total' => Room::count(),
            'active' => Room::where('is_active', true)->count(),
            'inactive' => Room::where('is_active', false)->count(),
        ];

        $subjects = [
            'total' => Subject::count(),
            'active' => Subject::where('is_active', true)->count(),
            'inactive' => Subject::where('is_active', false)->count(),
        ];

        $weekCalendars = [
            'total' => WeekCalendar::count(),
            'active' => WeekCalendar::where('is_active', true)->count(),
            'inactive' => WeekCalendar::where('is_active', false)->count(),
        ];

        return view('dashboard', compact('levels', 'teachers', 'rooms', 'subjects', 'weekCalendars'));
    }
}
