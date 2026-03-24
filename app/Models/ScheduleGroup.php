<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleGroup extends Model
{
    protected $fillable = [
        'nom',
        'heure_entree',
        'heure_sortie',
        'marge_retard',
        'planning_semaine',
        'actif',
    ];

    protected $casts = [
        'planning_semaine' => 'array',
        'actif' => 'boolean',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'schedule_group_id');
    }
}