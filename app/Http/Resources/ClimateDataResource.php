<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClimateDataResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'sensor_id' => $this->sensor_id,
            'sensor_name' => $this->sensor?->name,
            'temperature' => $this->temperature,
            'humidity' => $this->humidity,
            'rainfall' => $this->rainfall,
            'air_quality' => $this->air_quality,
            'wind_speed' => $this->wind_speed,
            'soil_moisture' => $this->soil_moisture,
            'pressure' => $this->pressure,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
        ];
    }
}
