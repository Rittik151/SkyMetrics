<?php

namespace Tests\Feature;

use App\Models\Sensor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_crud_flow_works(): void
    {
        $user = User::factory()->create();

        $sensor = Sensor::create([
            'user_id' => $user->id,
            'name' => 'Report Node',
            'device_id' => 'RPT-1001',
            'location' => 'East Field',
            'sensor_type' => 'humidity',
            'status' => 'active',
        ]);

        $createResponse = $this->postJson('/api/reports', [
            'user_id' => $user->id,
            'sensor_id' => $sensor->id,
            'report_type' => 'daily',
            'title' => 'Daily Climate Summary',
            'description' => 'Summary of daily readings',
            'data' => ['avg_temp' => 28.1, 'avg_humidity' => 67.4],
            'format' => 'pdf',
            'period_start' => now()->startOfDay()->toDateTimeString(),
            'period_end' => now()->endOfDay()->toDateTimeString(),
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('title', 'Daily Climate Summary')
            ->assertJsonPath('report_type', 'daily');

        $reportId = $createResponse->json('id');

        $this->getJson('/api/reports?user_id='.$user->id)
            ->assertOk()
            ->assertJsonPath('data.0.id', $reportId);

        $this->getJson('/api/reports/'.$reportId)
            ->assertOk()
            ->assertJsonPath('id', $reportId);

        $this->putJson('/api/reports/'.$reportId, [
            'title' => 'Updated Daily Climate Summary',
        ])
            ->assertOk()
            ->assertJsonPath('title', 'Updated Daily Climate Summary');

        $this->deleteJson('/api/reports/'.$reportId)
            ->assertNoContent();
    }
}
