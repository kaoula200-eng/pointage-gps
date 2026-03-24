<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'matricule',
        'poste',
        'departement',
        'date_embauche',
        'schedule_group_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scheduleGroup()
    {
        return $this->belongsTo(ScheduleGroup::class, 'schedule_group_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}