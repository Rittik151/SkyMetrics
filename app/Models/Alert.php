<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'type',
        'message',
        'description',
        'severity',
        'status',
        'threshold_value',
        'actual_value',
        'acknowledged_at',
        'resolved_at',
    ];

    protected $casts = [
        'threshold_value' => 'decimal:2',
        'actual_value' => 'decimal:2',
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function sensor(): BelongsTo
    {
        return $this->belongsTo(Sensor::class);
    }
}
