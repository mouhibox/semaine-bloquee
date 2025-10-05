<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Level;
use App\Models\Teacher;
use App\Models\Room;
use App\Models\Subject;
use App\Models\BlockedWeek;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        // Build statistics arrays
        $levels = [
            'total' => Level::count(),
            'active' => Level::where('is_active', 1)->count(),
            'inactive' => Level::where('is_active', 0)->count(),
        ];

        $teachers = [
            'total' => Teacher::count(),
            'active' => Teacher::where('is_active', 1)->count(),
            'inactive' => Teacher::where('is_active', 0)->count(),
        ];

        $rooms = [
            'total' => Room::count(),
            'active' => Room::where('is_active', 1)->count(),
            'inactive' => Room::where('is_active', 0)->count(),
        ];

        $subjects = [
            'total' => Subject::count(),
            'active' => Subject::where('is_active', 1)->count(),
            'inactive' => Subject::where('is_active', 0)->count(),
        ];

        $blockedWeeks = [
            'total' => BlockedWeek::count(),
            'active' => BlockedWeek::where('is_active', 1)->count(),
            'inactive' => BlockedWeek::where('is_active', 0)->count(),
        ];

        $schedules = [
            'total' => Schedule::count(),
            'active' => Schedule::whereHas('blockedWeek', fn($q) => $q->where('is_active', 1))->count(),
            'inactive' => Schedule::whereHas('blockedWeek', fn($q) => $q->where('is_active', 0))->count(),
        ];

        return view('dashboard', compact(
            'levels',
            'teachers',
            'rooms',
            'subjects',
            'blockedWeeks',
            'schedules'
        ));
    }
}
