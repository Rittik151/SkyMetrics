<?php

namespace App\Http\Controllers;

use App\Models\ClimateData;
use App\Models\Sensor;
use Illuminate\Http\Request;

class ClimateDataController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->integer('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $query = ClimateData::query()
            ->when($request->filled('sensor_id'), fn ($q) => $q->where('sensor_id', $request->integer('sensor_id')))
            ->when($request->filled('from'), fn ($q) => $q->where('created_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->where('created_at', '<=', $request->input('to')))
            ->orderByDesc('created_at');

        return response()->json($query->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sensor_id' => ['required', 'exists:sensors,id'],
            'temperature' => ['nullable', 'numeric'],
            'humidity' => ['nullable', 'numeric'],
            'rainfall' => ['nullable', 'numeric'],
            'air_quality' => ['nullable', 'numeric'],
            'wind_speed' => ['nullable', 'numeric'],
            'soil_moisture' => ['nullable', 'numeric'],
            'pressure' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $climateData = ClimateData::create($validated);
        $climateData->sensor()->update(['last_data_received' => now()]);

        return response()->json($climateData, 201);
    }

    public function show(ClimateData $climateDatum)
    {
        return response()->json($climateDatum);
    }

    public function update(Request $request, ClimateData $climateDatum)
    {
        $validated = $request->validate([
            'sensor_id' => ['sometimes', 'exists:sensors,id'],
            'temperature' => ['nullable', 'numeric'],
            'humidity' => ['nullable', 'numeric'],
            'rainfall' => ['nullable', 'numeric'],
            'air_quality' => ['nullable', 'numeric'],
            'wind_speed' => ['nullable', 'numeric'],
            'soil_moisture' => ['nullable', 'numeric'],
            'pressure' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $climateDatum->update($validated);

        return response()->json($climateDatum->fresh());
    }

    public function destroy(ClimateData $climateDatum)
    {
        $climateDatum->delete();

        return response()->json(null, 204);
    }

    public function bySensor(Sensor $sensor, Request $request)
    {
        $perPage = (int) $request->integer('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $data = $sensor->climateData()->orderByDesc('created_at')->paginate($perPage);

        return response()->json($data);
    }

        /**
         * Summary endpoint used by the dashboard.
         * Returns the latest record plus a recent time-series for charts.
         */
        public function summary(Request $request)
        {
            $limit = intval($request->query('limit', 200));

            $rows = ClimateData::orderBy('created_at', 'desc')->limit($limit)->get()->reverse()->values();

            $latest = $rows->last();

            return response()->json([
                'latest' => $latest,
                'series' => $rows,
            ]);
        }
}
