<?php

namespace App\Console\Commands;

use App\Models\Alert;
use App\Models\Sensor;
use App\Notifications\WeatherAlertNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class ScanWeatherAlerts extends Command
{
    protected $signature = 'weather-alerts:scan {--limit=200 : Maximum sensors to inspect}';

    protected $description = 'Scan recent climate readings and create weather alerts when thresholds are exceeded.';

    public function handle(): int
    {
        $sensors = Sensor::query()
            ->with(['user', 'climateData' => fn ($query) => $query->orderByDesc('created_at')])
            ->limit((int) $this->option('limit'))
            ->get();

        $created = 0;

        foreach ($sensors as $sensor) {
            $reading = $sensor->climateData->first();

            if (! $reading) {
                continue;
            }

            foreach ($this->rules() as $rule) {
                $value = data_get($reading, $rule['field']);

                if ($value === null) {
                    continue;
                }

                $matches = $rule['direction'] === 'above'
                    ? $value > $rule['threshold']
                    : $value < $rule['threshold'];

                if (! $matches) {
                    continue;
                }

                $exists = Alert::query()
                    ->where('sensor_id', $sensor->id)
                    ->where('type', $rule['type'])
                    ->where('status', 'pending')
                    ->exists();

                if ($exists) {
                    continue;
                }

                $alert = Alert::create([
                    'sensor_id' => $sensor->id,
                    'type' => $rule['type'],
                    'message' => $rule['message'],
                    'description' => $rule['description'],
                    'severity' => $rule['severity'],
                    'status' => 'pending',
                    'threshold_value' => $rule['threshold'],
                    'actual_value' => $value,
                ]);

                if ($sensor->user) {
                    Notification::send($sensor->user, new WeatherAlertNotification($alert->load('sensor')));
                }

                $created++;
            }
        }

        $this->info("Weather alerts scan complete. Created {$created} alert(s).");

        return self::SUCCESS;
    }

    private function rules(): array
    {
        return [
            [
                'field' => 'temperature',
                'type' => 'high_temperature',
                'message' => 'Temperature has crossed the safe threshold.',
                'description' => 'A heat alert is issued when the latest temperature is above 40°C.',
                'severity' => 'high',
                'threshold' => 40,
                'direction' => 'above',
            ],
            [
                'field' => 'rainfall',
                'type' => 'flood_warning',
                'message' => 'Rainfall level indicates a possible flood risk.',
                'description' => 'Flood warning is triggered when rainfall is unusually high.',
                'severity' => 'critical',
                'threshold' => 100,
                'direction' => 'above',
            ],
            [
                'field' => 'soil_moisture',
                'type' => 'low_soil_moisture',
                'message' => 'Soil moisture is below the recommended level.',
                'description' => 'Low soil moisture alert helps prevent crop stress and irrigation delays.',
                'severity' => 'medium',
                'threshold' => 20,
                'direction' => 'below',
            ],
            [
                'field' => 'air_quality',
                'type' => 'poor_air_quality',
                'message' => 'Air quality has dropped below the safe range.',
                'description' => 'Poor air quality alerts help monitor harmful environmental conditions.',
                'severity' => 'medium',
                'threshold' => 150,
                'direction' => 'above',
            ],
        ];
    }
}
