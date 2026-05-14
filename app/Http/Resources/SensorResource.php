<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SensorResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'device_id' => $this->device_id,
            'location' => $this->location,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'sensor_type' => $this->sensor_type,
            'status' => $this->status,
            'description' => $this->description,
            'last_data_received' => $this->last_data_received?->diffForHumans(),
            'active_alerts' => $this->alerts()->where('status', 'pending')->count(),
            'latest_reading' => new ClimateDataResource($this->latestReading()),
            'created_at' => $this->created_at,
        ];
    }
}
