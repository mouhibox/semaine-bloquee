<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'blocked_week_id',
        'level_id',
        'subject_id',
        'teacher_id',
        'reserve_teacher_id',
        'room_id',
        'start_time',
        'end_time',
    ];

    public function blockedWeek()
    {
        return $this->belongsTo(BlockedWeek::class);
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function reserveTeacher()
    {
        return $this->belongsTo(Teacher::class, 'reserve_teacher_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
