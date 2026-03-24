<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'nom',
        'latitude',
        'longitude',
        'rayon_metres',
        'wifi_ip_range',
    ];
}