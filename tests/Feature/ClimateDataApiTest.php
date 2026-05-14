<?php

namespace Tests\Feature;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClimateDataApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_climate_data_crud_and_by_sensor_flow_works(): void
    {
        $user = User::factory()->create();

        $sensor = Sensor::create([
            'user_id' => $user->id,
            'name' => 'Weather Node',
            'device_id' => 'CLM-1001',
            'location' => 'Farm North',
            'sensor_type' => 'multi-sensor',
            'status' => 'active',
        ]);

        $createResponse = $this->postJson('/api/climate-data', [
            'sensor_id' => $sensor->id,
            'temperature' => 29.5,
            'humidity' => 70.2,
            'soil_moisture' => 43.1,
            'notes' => 'Morning reading',
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('sensor_id', $sensor->id)
            ->assertJsonPath('notes', 'Morning reading');

        $climateDataId = $createResponse->json('id');

        $this->getJson('/api/climate-data?sensor_id='.$sensor->id)
            ->assertOk()
            ->assertJsonPath('data.0.id', $climateDataId);

        $this->getJson('/api/climate-data/sensor/'.$sensor->id)
            ->assertOk()
            ->assertJsonPath('data.0.id', $climateDataId);

        $this->putJson('/api/climate-data/'.$climateDataId, [
            'notes' => 'Updated reading',
        ])
            ->assertOk()
            ->assertJsonPath('notes', 'Updated reading');

        $this->deleteJson('/api/climate-data/'.$climateDataId)
            ->assertNoContent();
    }
}
