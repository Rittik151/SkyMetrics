<?php

namespace Tests\Feature;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlertApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_alert_crud_acknowledge_and_resolve_flow_works(): void
    {
        $user = User::factory()->create();

        $sensor = Sensor::create([
            'user_id' => $user->id,
            'name' => 'Alert Node',
            'device_id' => 'ALT-1001',
            'location' => 'Greenhouse',
            'sensor_type' => 'temperature',
            'status' => 'active',
        ]);

        $createResponse = $this->postJson('/api/alerts', [
            'sensor_id' => $sensor->id,
            'type' => 'temperature_high',
            'message' => 'Temperature exceeded threshold',
            'severity' => 'high',
            'threshold_value' => 35,
            'actual_value' => 39.2,
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('severity', 'high');

        $alertId = $createResponse->json('id');

        $this->patchJson('/api/alerts/'.$alertId.'/acknowledge')
            ->assertOk()
            ->assertJsonPath('status', 'acknowledged');

        $this->patchJson('/api/alerts/'.$alertId.'/resolve')
            ->assertOk()
            ->assertJsonPath('status', 'resolved');

        $this->getJson('/api/alerts?status=resolved')
            ->assertOk()
            ->assertJsonPath('data.0.id', $alertId);

        $this->deleteJson('/api/alerts/'.$alertId)
            ->assertNoContent();
    }
}
