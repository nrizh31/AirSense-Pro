<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $table = 'sensor_data';
    
    protected $fillable = [
        'aqi',
        'temperature',
        'humidity',
        'motion_detected',
        'air_status'
    ];

    protected $casts = [
        'motion_detected' => 'boolean',
        'aqi' => 'float',
        'temperature' => 'float',
        'humidity' => 'float',
    ];
}