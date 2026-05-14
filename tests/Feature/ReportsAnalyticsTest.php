<?php

namespace Tests\Feature;

use App\Models\ClimateData;
use App\Models\Sensor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_analytics_endpoint_returns_summary_and_trends(): void
    {
        $user = User::factory()->create();
        $sensor = Sensor::create([
            'user_id' => $user->id,
            'name' => 'Analytics Node',
            'device_id' => 'RPT-1001',
            'location' => 'North Plot',
            'sensor_type' => 'multi-sensor',
            'status' => 'active',
        ]);

        ClimateData::create([
            'sensor_id' => $sensor->id,
            'temperature' => 24.8,
            'humidity' => 72.0,
            'rainfall' => 11.0,
            'air_quality' => 84,
            'wind_speed' => 2.9,
            'soil_moisture' => 33.5,
            'pressure' => 1006.1,
            'created_at' => now()->subDays(4),
        ]);

        ClimateData::create([
            'sensor_id' => $sensor->id,
            'temperature' => 26.1,
            'humidity' => 71.2,
            'rainfall' => 12.0,
            'air_quality' => 86,
            'wind_speed' => 3.0,
            'soil_moisture' => 32.8,
            'pressure' => 1005.7,
            'created_at' => now()->subDays(3),
        ]);

        ClimateData::create([
            'sensor_id' => $sensor->id,
            'temperature' => 27.0,
            'humidity' => 69.9,
            'rainfall' => 13.0,
            'air_quality' => 88,
            'wind_speed' => 3.2,
            'soil_moisture' => 31.9,
            'pressure' => 1005.0,
            'created_at' => now()->subDays(2),
        ]);

        ClimateData::create([
            'sensor_id' => $sensor->id,
            'temperature' => 41.7,
            'humidity' => 61.8,
            'rainfall' => 20.8,
            'air_quality' => 154,
            'wind_speed' => 4.8,
            'soil_moisture' => 19.4,
            'pressure' => 1001.9,
            'created_at' => now(),
        ]);

        $response = $this->getJson('/api/reports/analytics?days=7');

        $response
            ->assertOk()
            ->assertJsonPath('summary.average_temperature', 29.9)
            ->assertJsonPath('trend.direction', 'rising')
            ->assertJsonPath('rain_prediction.level', 'high')
            ->assertJsonPath('pollution_analysis.level', 'moderate');
    }

    public function test_reports_web_pages_are_available(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'role' => 'researcher',
        ]);

        $this->actingAs($user)
            ->get('/reports')
            ->assertOk();

        $this->actingAs($user)
            ->get('/reports/print')
            ->assertOk();
    }
}
