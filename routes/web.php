<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

// Halaman utama (dashboard)
Route::get('/', [SensorController::class, 'dashboard']);