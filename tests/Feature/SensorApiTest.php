<?php

namespace Tests\Feature;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SensorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_sensor_crud_flow_works(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->postJson('/api/sensors', [
            'user_id' => $user->id,
            'name' => 'Field Sensor A',
            'device_id' => 'DEV-1001',
            'location' => 'Plot 7',
            'sensor_type' => 'multi-sensor',
            'status' => 'active',
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('name', 'Field Sensor A')
            ->assertJsonPath('device_id', 'DEV-1001');

        $sensorId = $createResponse->json('id');

        $this->getJson('/api/sensors')
            ->assertOk()
            ->assertJsonPath('data.0.id', $sensorId);

        $this->getJson('/api/sensors/'.$sensorId)
            ->assertOk()
            ->assertJsonPath('id', $sensorId);

        $this->putJson('/api/sensors/'.$sensorId, [
            'name' => 'Field Sensor A - Updated',
            'status' => 'maintenance',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Field Sensor A - Updated')
            ->assertJsonPath('status', 'maintenance');

        $this->deleteJson('/api/sensors/'.$sensorId)
            ->assertNoContent();

        $this->assertSoftDeleted(Sensor::class, ['id' => $sensorId]);
    }
}
