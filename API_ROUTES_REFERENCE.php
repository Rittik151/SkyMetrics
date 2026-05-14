<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\ClimateDataController;
use App\Http\Controllers\AlertController;

/**
 * Public Routes (No Authentication Required)
 */

/**
 * Protected Routes (Require API Token Authentication)
 */
Route::middleware('auth:sanctum')->group(function () {
    
    // User Profile
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Sensors API
    Route::apiResource('sensors', SensorController::class);
    Route::post('sensors/{sensor}/activate', [SensorController::class, 'activate']);
    Route::post('sensors/{sensor}/deactivate', [SensorController::class, 'deactivate']);
    Route::post('sensors/{sensor}/generate-token', [SensorController::class, 'generateToken']);

    // Climate Data Submission (Main IoT Endpoint)
    Route::post('sensor-data', [ClimateDataController::class, 'store']);
    Route::get('climate-data', [ClimateDataController::class, 'index']);
    Route::get('climate-data/sensor/{sensor}', [ClimateDataController::class, 'bySensor']);

    // Alerts
    Route::apiResource('alerts', AlertController::class)->only(['index', 'show']);
    Route::patch('alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge']);
    Route::patch('alerts/{alert}/resolve', [AlertController::class, 'resolve']);

    // Reports
    Route::get('reports', [ReportController::class, 'index']);
    Route::post('reports', [ReportController::class, 'store']);
    Route::get('reports/{report}', [ReportController::class, 'show']);

    // Dashboard Stats
    Route::get('stats/dashboard', function () {
        return response()->json([
            'total_sensors' => auth()->user()->sensors()->count(),
            'active_sensors' => auth()->user()->sensors()->where('status', 'active')->count(),
            'pending_alerts' => auth()->user()->sensors()->with('alerts')->whereHas('alerts', function ($q) {
                $q->where('status', 'pending');
            })->count(),
            'total_climate_readings' => \App\Models\ClimateData::whereIn('sensor_id', auth()->user()->sensors()->pluck('id'))->count(),
        ]);
    });
});

/**
 * EXAMPLE API USAGE:
 * 
 * 1. Generate API Token:
 *    POST /api/sensors/1/generate-token
 *    Header: Authorization: Bearer YOUR_SANCTUM_TOKEN
 * 
 * 2. Create Sensor:
 *    POST /api/sensors
 *    Header: Authorization: Bearer API_TOKEN
 *    Body: {
 *      "name": "Temperature Sensor",
 *      "device_id": "TEMP_001",
 *      "location": "Field A",
 *      "sensor_type": "temperature"
 *    }
 * 
 * 3. Submit Climate Data (Most Important - for IoT devices):
 *    POST /api/sensor-data
 *    Header: Authorization: Bearer API_TOKEN
 *    Body: {
 *      "sensor_id": 1,
 *      "temperature": 32.5,
 *      "humidity": 68.2,
 *      "rainfall": 5.0,
 *      "air_quality": 120,
 *      "wind_speed": 15.3,
 *      "soil_moisture": 40.5,
 *      "pressure": 1002.5
 *    }
 * 
 * 4. Get Climate Data:
 *    GET /api/climate-data?sensor_id=1&limit=100
 *    Header: Authorization: Bearer API_TOKEN
 * 
 * 5. Get Alerts:
 *    GET /api/alerts?status=pending&severity=high
 *    Header: Authorization: Bearer API_TOKEN
 * 
 * 6. Acknowledge Alert:
 *    PATCH /api/alerts/1/acknowledge
 *    Header: Authorization: Bearer API_TOKEN
 */
