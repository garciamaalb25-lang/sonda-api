<?php

require __DIR__.'/auth.php';

use App\Http\Controllers\ForecastController;
use App\Http\Controllers\LicenseController;
use App\Http\Controllers\TideController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ZoneController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('zones', ZoneController::class);
    Route::apiResource('forecasts', ForecastController::class);
    Route::apiResource('tides', TideController::class);
    Route::apiResource('licenses', LicenseController::class);
    Route::apiResource('users', UserController::class);
});
