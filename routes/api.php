<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

// API untuk ESP8266 kirim data
Route::post('/sensor/data', [SensorController::class, 'store']);

// API untuk ambil data terbaru (untuk monitoring)
Route::get('/sensor/latest', [SensorController::class, 'latest']);

// API untuk ambil history
Route::get('/sensor/history', [SensorController::class, 'history']);