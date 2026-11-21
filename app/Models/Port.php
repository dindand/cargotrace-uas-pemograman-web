<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'country_code',
        'country_name',
        'city',
        'latitude',
        'longitude',
        'water_depth',
        'harbor_size',
        'port_congestion_level',
        'weather_temp',
        'weather_condition',
        'wave_height',
    ];
}
