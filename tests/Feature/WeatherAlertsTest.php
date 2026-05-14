<?php

namespace Tests\Feature;

use App\Models\ClimateData;
use App\Models\Sensor;
use App\Models\User;
use App\Notifications\WeatherAlertNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class WeatherAlertsTest extends TestCase
{
    use RefreshDatabase;

    public function test_weather_alert_scan_creates_alert_and_sends_notification(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $sensor = Sensor::create([
            'user_id' => $user->id,
            'name' => 'Field Node 1',
            'device_id' => 'WX-1001',
            'location' => 'North Field',
            'sensor_type' => 'multi-sensor',
            'status' => 'active',
        ]);

        ClimateData::create([
            'sensor_id' => $sensor->id,
            'temperature' => 41.5,
            'humidity' => 46.2,
            'rainfall' => 2.1,
            'air_quality' => 98,
            'wind_speed' => 3.2,
            'soil_moisture' => 28.5,
            'pressure' => 1008.3,
        ]);

        $this->artisan('weather-alerts:scan')
            ->assertExitCode(0);

        $this->assertDatabaseHas('alerts', [
            'sensor_id' => $sensor->id,
            'type' => 'high_temperature',
            'status' => 'pending',
        ]);

        Notification::assertSentTo($user, WeatherAlertNotification::class);
    }
}
