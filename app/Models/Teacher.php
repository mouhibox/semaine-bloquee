<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'uid',
        'name',
        'email',
        'phone',
        'specialty',
        'grade',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
