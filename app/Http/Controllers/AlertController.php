<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->integer('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $alerts = Alert::query()
            ->with('sensor')
            ->when($request->filled('sensor_id'), fn ($q) => $q->where('sensor_id', $request->integer('sensor_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('severity'), fn ($q) => $q->where('severity', $request->input('severity')))
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json($alerts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sensor_id' => ['required', 'exists:sensors,id'],
            'type' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'severity' => ['nullable', Rule::in(['low', 'medium', 'high', 'critical'])],
            'status' => ['nullable', Rule::in(['pending', 'acknowledged', 'resolved'])],
            'threshold_value' => ['nullable', 'numeric'],
            'actual_value' => ['nullable', 'numeric'],
        ]);

        $alert = Alert::create($validated);

        return response()->json($alert->fresh()->load('sensor'), 201);
    }

    public function show(Alert $alert)
    {
        return response()->json($alert->load('sensor'));
    }

    public function update(Request $request, Alert $alert)
    {
        $validated = $request->validate([
            'sensor_id' => ['sometimes', 'exists:sensors,id'],
            'type' => ['sometimes', 'string', 'max:255'],
            'message' => ['sometimes', 'string'],
            'description' => ['nullable', 'string'],
            'severity' => ['sometimes', Rule::in(['low', 'medium', 'high', 'critical'])],
            'status' => ['sometimes', Rule::in(['pending', 'acknowledged', 'resolved'])],
            'threshold_value' => ['nullable', 'numeric'],
            'actual_value' => ['nullable', 'numeric'],
        ]);

        if (($validated['status'] ?? null) === 'acknowledged' && $alert->acknowledged_at === null) {
            $validated['acknowledged_at'] = now();
        }

        if (($validated['status'] ?? null) === 'resolved' && $alert->resolved_at === null) {
            $validated['resolved_at'] = now();
        }

        $alert->update($validated);

        return response()->json($alert->fresh()->load('sensor'));
    }

    public function destroy(Alert $alert)
    {
        $alert->delete();

        return response()->json(null, 204);
    }

    public function acknowledge(Alert $alert)
    {
        if ($alert->status === 'resolved') {
            return response()->json([
                'message' => 'Resolved alerts cannot be acknowledged.',
            ], 422);
        }

        $alert->update([
            'status' => 'acknowledged',
            'acknowledged_at' => $alert->acknowledged_at ?? now(),
        ]);

        return response()->json($alert->fresh()->load('sensor'));
    }

    public function resolve(Alert $alert)
    {
        $alert->update([
            'status' => 'resolved',
            'acknowledged_at' => $alert->acknowledged_at ?? now(),
            'resolved_at' => $alert->resolved_at ?? now(),
        ]);

        return response()->json($alert->fresh()->load('sensor'));
    }
}
