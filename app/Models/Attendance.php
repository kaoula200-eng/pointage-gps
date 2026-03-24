<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'type_pointage',
        'date_heure',
        'latitude',
        'longitude',
        'ip_address',
        'wifi_name',
        'statut',
        'motif_refus',
        'retard_minutes',
        'source',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}