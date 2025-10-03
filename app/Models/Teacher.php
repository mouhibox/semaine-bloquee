<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialty',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // 🔗 Relationships

    // A teacher can teach many subjects
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    // A teacher may appear in many calendars (e.g., classes scheduled)
    public function weekCalendars()
    {
        return $this->hasMany(WeekCalendar::class);
    }
}
