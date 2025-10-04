<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockedWeek extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'description',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Professeurs actifs (qui vont servir)
     */
    public function activeTeachers()
    {
        return $this->belongsToMany(User::class, 'blocked_week_active_teachers', 'blocked_week_id', 'teacher_id')
            ->withTimestamps();
    }
    

    /**
     * Professeurs de réserve
     */
    public function reserveTeachers()
    {
        return $this->belongsToMany(User::class, 'blocked_week_reserve_teachers', 'blocked_week_id', 'teacher_id')
            ->withPivot('priority')
            ->withTimestamps()
            ->orderBy('priority');
    }

    /**
     * Tous les professeurs (actifs + réserve)
     */
    public function allTeachers()
    {
        return $this->activeTeachers->merge($this->reserveTeachers);
    }

    /**
     * Vérifier si une date est dans cette semaine bloquée
     */
    public function containsDate($date)
    {
        $date = \Carbon\Carbon::parse($date);
        return $date->between($this->start_date, $this->end_date);
    }

    /**
     * Scope pour les semaines actives
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope pour les semaines en cours ou à venir
     */
    public function scopeUpcoming($query)
    {
        return $query->where('end_date', '>=', now()->toDateString());
    }
}
