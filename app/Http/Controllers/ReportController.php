<?php

namespace App\Http\Controllers;

use App\Models\ClimateData;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Collection;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->integer('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $reports = Report::query()
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->integer('user_id')))
            ->when($request->filled('sensor_id'), fn ($q) => $q->where('sensor_id', $request->integer('sensor_id')))
            ->when($request->filled('report_type'), fn ($q) => $q->where('report_type', $request->input('report_type')))
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json($reports);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'sensor_id' => ['nullable', 'exists:sensors,id'],
            'report_type' => ['required', Rule::in(['daily', 'weekly', 'monthly', 'yearly', 'custom'])],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'data' => ['nullable', 'array'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'format' => ['nullable', Rule::in(['pdf', 'csv', 'excel'])],
            'period_start' => ['required', 'date'],
            'period_end' => ['required', 'date', 'after_or_equal:period_start'],
        ]);

        $report = Report::create($validated);

        return response()->json($report, 201);
    }

    public function show(Report $report)
    {
        return response()->json($report);
    }

    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'user_id' => ['sometimes', 'exists:users,id'],
            'sensor_id' => ['nullable', 'exists:sensors,id'],
            'report_type' => ['sometimes', Rule::in(['daily', 'weekly', 'monthly', 'yearly', 'custom'])],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'data' => ['nullable', 'array'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'format' => ['sometimes', Rule::in(['pdf', 'csv', 'excel'])],
            'period_start' => ['sometimes', 'date'],
            'period_end' => ['sometimes', 'date'],
        ]);

        $report->update($validated);

        return response()->json($report->fresh());
    }

    public function destroy(Report $report)
    {
        $report->delete();

        return response()->json(null, 204);
    }

    public function analytics(Request $request)
    {
        $days = max(1, min((int) $request->integer('days', 30), 365));
        $startDate = now()->subDays($days - 1)->startOfDay();

        $records = ClimateData::query()
            ->where('created_at', '>=', $startDate)
            ->orderBy('created_at')
            ->get();

        $daily = $this->buildDailySeries($records);
        $latest = $records->last();
        $temperatureTrend = $this->compareRecentAverages($records, 'temperature');
        $rainPrediction = $this->predictRain($daily);
        $pollutionAnalysis = $this->analyzePollution($records);

        return response()->json([
            'range_days' => $days,
            'latest' => $latest,
            'summary' => [
                'average_temperature' => round((float) ($records->avg('temperature') ?? 0), 2),
                'average_humidity' => round((float) ($records->avg('humidity') ?? 0), 2),
                'average_air_quality' => round((float) ($records->avg('air_quality') ?? 0), 2),
                'average_wind_speed' => round((float) ($records->avg('wind_speed') ?? 0), 2),
                'average_soil_moisture' => round((float) ($records->avg('soil_moisture') ?? 0), 2),
                'average_pressure' => round((float) ($records->avg('pressure') ?? 0), 2),
                'total_rainfall' => round((float) ($records->sum('rainfall') ?? 0), 2),
            ],
            'trend' => $temperatureTrend,
            'rain_prediction' => $rainPrediction,
            'pollution_analysis' => $pollutionAnalysis,
            'daily' => $daily->values(),
            'weekly' => $this->buildWeeklySeries($daily),
        ]);
    }

    private function buildDailySeries(Collection $records): Collection
    {
        return $records
            ->groupBy(fn ($item) => Carbon::parse($item->created_at)->toDateString())
            ->map(function (Collection $group, string $date) {
                return [
                    'date' => $date,
                    'temperature' => round((float) $group->avg('temperature'), 2),
                    'humidity' => round((float) $group->avg('humidity'), 2),
                    'rainfall' => round((float) $group->sum('rainfall'), 2),
                    'air_quality' => round((float) $group->avg('air_quality'), 2),
                    'wind_speed' => round((float) $group->avg('wind_speed'), 2),
                    'soil_moisture' => round((float) $group->avg('soil_moisture'), 2),
                    'pressure' => round((float) $group->avg('pressure'), 2),
                ];
            })
            ->sortBy('date')
            ->values();
    }

    private function buildWeeklySeries(Collection $daily): Collection
    {
        return $daily
            ->groupBy(fn ($item) => Carbon::parse($item['date'])->startOfWeek()->toDateString())
            ->map(function (Collection $group, string $weekStart) {
                return [
                    'week_start' => $weekStart,
                    'temperature' => round((float) $group->avg('temperature'), 2),
                    'humidity' => round((float) $group->avg('humidity'), 2),
                    'rainfall' => round((float) $group->sum('rainfall'), 2),
                    'air_quality' => round((float) $group->avg('air_quality'), 2),
                ];
            })
            ->sortBy('week_start')
            ->values();
    }

    private function compareRecentAverages(Collection $records, string $field): array
    {
        if ($records->isEmpty()) {
            return ['direction' => 'stable', 'delta' => 0, 'message' => 'Not enough data'];
        }

        $earlier = (float) data_get($records->first(), $field, 0);
        $recent = (float) data_get($records->last(), $field, 0);
        $delta = round(((float) $recent - (float) $earlier), 2);

        return [
            'direction' => $delta > 0 ? 'rising' : ($delta < 0 ? 'falling' : 'stable'),
            'delta' => $delta,
            'message' => $delta > 0
                ? 'Temperature trend is rising.'
                : ($delta < 0 ? 'Temperature trend is falling.' : 'Temperature trend is stable.'),
        ];
    }

    private function predictRain(Collection $daily): array
    {
        $recentRain = (float) $daily->take(-5)->avg('rainfall');

        return [
            'level' => $recentRain >= 10 ? 'high' : ($recentRain >= 3 ? 'moderate' : 'low'),
            'message' => $recentRain >= 10
                ? 'Heavy rainfall pattern suggests flood watch.'
                : ($recentRain >= 3 ? 'Moderate rain activity detected.' : 'Low rainfall suggests dry conditions.'),
            'recent_average_rainfall' => round($recentRain, 2),
        ];
    }

    private function analyzePollution(Collection $records): array
    {
        $avgAirQuality = (float) $records->avg('air_quality');

        return [
            'level' => $avgAirQuality >= 150 ? 'poor' : ($avgAirQuality >= 100 ? 'moderate' : 'good'),
            'message' => $avgAirQuality >= 150
                ? 'Air quality is poor and may require immediate attention.'
                : ($avgAirQuality >= 100 ? 'Air quality is moderate. Monitor exposure.' : 'Air quality looks acceptable.'),
            'average_air_quality' => round($avgAirQuality, 2),
        ];
    }
}
