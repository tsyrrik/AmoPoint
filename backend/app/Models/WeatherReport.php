<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherReport extends Model
{
    /** @use HasFactory<\Database\Factories\WeatherReportFactory> */
    use HasFactory;

    protected $fillable = [
        'latitude',
        'longitude',
        'city',
        'temperature',
        'wind_speed',
        'weather_code',
        'fetched_at',
    ];

    protected $casts = [
        'fetched_at'  => 'datetime',
        'temperature' => 'decimal:2',
        'wind_speed'  => 'decimal:2',
        'latitude'    => 'decimal:4',
        'longitude'   => 'decimal:4',
    ];
}
