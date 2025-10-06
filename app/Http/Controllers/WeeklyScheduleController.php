<?php

namespace App\Http\Controllers;

use App\Models\WeeklySchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WeeklyScheduleController extends Controller
{
    /**
     * Display the weekly schedule
     */
    public function index(Request $request)
    {
        // Get start and end dates from request or use current week
        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))
            : Carbon::now()->startOfWeek();

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))
            : Carbon::now()->endOfWeek();

        // Get existing schedules from database for the date range
        $existingSchedules = WeeklySchedule::betweenDates($startDate, $endDate)
            ->orderBy('date')
            ->get()
            ->keyBy(function ($schedule) {
                return $schedule->date->format('Y-m-d');
            });

        // Create complete schedule list (mix of existing and temporary)
        $schedules = collect();
        $currentDate = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($currentDate->lte($end)) {
            $dateKey = $currentDate->format('Y-m-d');

            // If date exists in database, use it; otherwise create temporary
            if ($existingSchedules->has($dateKey)) {
                $schedules->push($existingSchedules->get($dateKey));
            } else {
                $schedule = new WeeklySchedule([
                    'date' => $currentDate->copy(),
                    'is_selected' => false,
                ]);
                $schedules->push($schedule);
            }

            $currentDate->addDay();
        }

        return view('weekly-schedule.index', compact(
            'schedules',
            'startDate',
            'endDate',
        ));
    }

    /**
     * Update the weekly schedule
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'schedules' => 'required|array',
            'schedules.*.date' => 'required|date',
            'schedules.*.is_selected' => 'nullable',
            'morning_start' => 'required|date_format:H:i',
            'morning_end' => 'required|date_format:H:i',
            'evening_start' => 'required|date_format:H:i',
            'evening_end' => 'required|date_format:H:i',
        ]);

        // Only save checked schedules to database
        foreach ($validated['schedules'] as $scheduleData) {
            // Check if this schedule was checked in the form
            $isChecked = isset($scheduleData['is_selected']) && $scheduleData['is_selected'] == '1';

            // Only create/update record if checked
            if ($isChecked) {
                WeeklySchedule::updateOrCreate(
                    ['date' => $scheduleData['date']], // Find by date
                    [
                        'is_selected' => true,
                        'morning_start' => $validated['morning_start'],
                        'morning_end' => $validated['morning_end'],
                        'evening_start' => $validated['evening_start'],
                        'evening_end' => $validated['evening_end'],
                    ]
                );
            } else {
                // Delete schedule if it exists and is now unchecked
                WeeklySchedule::where('date', $scheduleData['date'])->delete();
            }
        }

        return redirect()
            ->back()
            ->with('success', 'تم حفظ التواريخ المحددة بنجاح');
    }

    /**
     * Delete a schedule
     */
    public function destroy($id)
    {
        $schedule = WeeklySchedule::findOrFail($id);
        $schedule->delete();

        return redirect()
            ->back()
            ->with('success', 'تم حذف الجدول بنجاح');
    }

    /**
     * Get selected schedules
     */
    public function getSelected()
    {
        $schedules = WeeklySchedule::selected()
            ->orderBy('date')
            ->get();

        return response()->json($schedules);
    }

    /**
     * Create temporary schedules for display only (not saved to database)
     */
    private function createTemporarySchedules($startDate, $endDate)
    {
        $schedules = collect();
        $currentDate = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($currentDate->lte($end)) {
            // Create a temporary model instance (not saved)
            $schedule = new WeeklySchedule([
                'date' => $currentDate->copy(),
                'is_selected' => false,
            ]);

            $schedules->push($schedule);
            $currentDate->addDay();
        }

        return $schedules;
    }
}
