<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\Auth\ApiTokenController;
use App\Http\Controllers\ClimateDataController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SensorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('auth/token', [ApiTokenController::class, 'store']);
Route::middleware('auth:sanctum')->get('auth/me', function (Request $request) {
	return response()->json($request->user()->only(['id', 'name', 'email', 'role']));
});

Route::apiResource('sensors', SensorController::class);
Route::apiResource('climate-data', ClimateDataController::class);
Route::get('climate-data/sensor/{sensor}', [ClimateDataController::class, 'bySensor']);

Route::get('climate-data/summary', [ClimateDataController::class, 'summary']);
Route::apiResource('alerts', AlertController::class);
Route::patch('alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge']);
Route::patch('alerts/{alert}/resolve', [AlertController::class, 'resolve']);

Route::get('reports/analytics', [ReportController::class, 'analytics']);
Route::apiResource('reports', ReportController::class);
