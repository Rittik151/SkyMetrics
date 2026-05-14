<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClimateData extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'temperature',
        'humidity',
        'rainfall',
        'air_quality',
        'wind_speed',
        'soil_moisture',
        'pressure',
        'notes',
    ];

    protected $casts = [
        'temperature' => 'decimal:2',
        'humidity' => 'decimal:2',
        'rainfall' => 'decimal:2',
        'air_quality' => 'decimal:2',
        'wind_speed' => 'decimal:2',
        'soil_moisture' => 'decimal:2',
        'pressure' => 'decimal:2',
    ];

    public function sensor(): BelongsTo
    {
        return $this->belongsTo(Sensor::class);
    }
}
