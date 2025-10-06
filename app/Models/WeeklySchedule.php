<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'is_selected',
        'morning_start',
        'morning_end',
        'evening_start',
        'evening_end',
    ];

    protected $casts = [
        'date' => 'date',
        'is_selected' => 'boolean',
    ];

    /**
     * Get formatted date in Arabic format (dd/mm/yyyy)
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->date->format('d/m/Y');
    }

    /**
     * Get day name in Arabic
     */
    public function getArabicDayNameAttribute(): string
    {
        $days = [
            'Sunday' => 'الأحد',
            'Monday' => 'الإثنين',
            'Tuesday' => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday' => 'الخميس',
            'Friday' => 'الجمعة',
            'Saturday' => 'السبت',
        ];

        return $days[$this->date->format('l')] ?? '';
    }

    /**
     * Scope to get schedules between dates
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope to get selected schedules
     */
    public function scopeSelected($query)
    {
        return $query->where('is_selected', true);
    }

    /**
     * Scope to get schedules for current week
     */
    public function scopeCurrentWeek($query)
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        return $query->whereBetween('date', [$startOfWeek, $endOfWeek]);
    }
    

}
