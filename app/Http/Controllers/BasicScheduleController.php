<?php

namespace App\Http\Controllers;

use App\Models\BasicSchedule;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BasicScheduleController extends Controller
{
    /**
     * Display the form for managing basic schedules and pre-fill data.
     */
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');

        $endDate = Carbon::parse($startDate)->addDays(5)->format('Y-m-d');

        // Generate dates in range
        $period = CarbonPeriod::create($startDate, $endDate);
        $dates = collect($period)->map(fn($date) => $date->format('Y-m-d'))->toArray();

        // Fetch current schedules
        $currentSchedules = BasicSchedule::whereBetween('schedule_date', [$startDate, $endDate])
            ->get()
            ->keyBy('schedule_date');

        return view('basicSchedule.index', compact('startDate', 'endDate', 'dates', 'currentSchedules'));
    }

    /**
     * Handle the form submission to update the basic schedules.
     */
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'morning_start' => 'nullable|date_format:H:i',
            'morning_end' => 'nullable|date_format:H:i',
            'evening_start' => 'nullable|date_format:H:i',
            'evening_end' => 'nullable|date_format:H:i',
            'closed_days' => 'nullable|array',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $scheduledDays = $request->closed_days ?? [];

        DB::beginTransaction();
        try {
            // Remove old schedules in range
            BasicSchedule::whereBetween('schedule_date', [$startDate, $endDate])->delete();

            // Prepare new records
            $now = now();
            $newSlots = [];
            foreach ($scheduledDays as $date) {
                if ($date >= $startDate && $date <= $endDate) {
                    $newSlots[] = [
                        'schedule_date' => $date,
                        'morning_start' => $request->morning_start,
                        'morning_end' => $request->morning_end,
                        'evening_start' => $request->evening_start,
                        'evening_end' => $request->evening_end,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (!empty($newSlots)) {
                BasicSchedule::insert($newSlots);
            }

            DB::commit();
            return redirect()->route('basicSchedule.index')
                ->with('success', 'Basic schedule updated successfully! ✅');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('basicSchedule.index')
                ->with('error', 'An error occurred during update. Please try again. ❌');
        }
    }
}
