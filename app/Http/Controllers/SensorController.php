<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SensorController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->integer('per_page', 15);
        $perPage = max(1, min($perPage, 100));

        $sensors = Sensor::query()
            ->when($request->filled('user_id'), fn ($query) => $query->where('user_id', $request->integer('user_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($sensors);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'device_id' => ['required', 'string', 'max:255', 'unique:sensors,device_id'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'sensor_type' => ['required', Rule::in(['temperature', 'humidity', 'soil_moisture', 'air_quality', 'wind_speed', 'rainfall', 'pressure', 'multi-sensor'])],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'maintenance'])],
            'description' => ['nullable', 'string'],
            'last_data_received' => ['nullable', 'date'],
        ]);

        $sensor = Sensor::create($validated);

        return response()->json($sensor, 201);
    }

    public function show(Sensor $sensor)
    {
        return response()->json($sensor);
    }

    public function update(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'user_id' => ['sometimes', 'exists:users,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'device_id' => ['sometimes', 'string', 'max:255', Rule::unique('sensors', 'device_id')->ignore($sensor->id)],
            'location' => ['sometimes', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'sensor_type' => ['sometimes', Rule::in(['temperature', 'humidity', 'soil_moisture', 'air_quality', 'wind_speed', 'rainfall', 'pressure', 'multi-sensor'])],
            'status' => ['sometimes', Rule::in(['active', 'inactive', 'maintenance'])],
            'description' => ['nullable', 'string'],
            'last_data_received' => ['nullable', 'date'],
        ]);

        $sensor->update($validated);

        return response()->json($sensor->fresh());
    }

    public function destroy(Sensor $sensor)
    {
        $sensor->delete();

        return response()->json(null, 204);
    }
}
