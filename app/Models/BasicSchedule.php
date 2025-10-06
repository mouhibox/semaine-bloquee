<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BasicSchedule extends Model
{
    use HasFactory;
    
    // Updated fillable column name
    protected $fillable = [
        'schedule_date',
        'morning_start',
        'morning_end',
        'evening_start',
        'evening_end',
    ];

    protected $casts = [
        'schedule_date' => 'date',
    ];
}
