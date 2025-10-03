<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function weekCalendars()
    {
        return $this->hasMany(WeekCalendar::class);
    }
}
