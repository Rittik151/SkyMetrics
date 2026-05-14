<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AlertResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'sensor_id' => $this->sensor_id,
            'sensor_name' => $this->sensor?->name,
            'type' => $this->type,
            'message' => $this->message,
            'description' => $this->description,
            'severity' => $this->severity,
            'status' => $this->status,
            'threshold_value' => $this->threshold_value,
            'actual_value' => $this->actual_value,
            'acknowledged_at' => $this->acknowledged_at,
            'resolved_at' => $this->resolved_at,
            'created_at' => $this->created_at,
        ];
    }
}
