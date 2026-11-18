<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Pintu masuk data dari ESP32
Route::post('/sensor/masuk', [SensorController::class, 'terimaData'])
    ->middleware('throttle:120,1')
    ->name('sensor.masuk');
