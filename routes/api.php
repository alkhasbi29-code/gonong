<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SensorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Pintu masuk data dari ESP32
Route::post('/sensor/masuk', [SensorController::class, 'terimaData'])
    ->middleware(['device.token', 'throttle:120,1'])
    ->name('sensor.masuk');

Route::get('/perangkat/{id_perangkat}/perintah', [DashboardController::class, 'deviceCommand'])
    ->middleware('device.token')
    ->name('sensor.perintah');
