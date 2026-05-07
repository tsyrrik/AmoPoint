<?php

use App\Http\Controllers\Api\TrackController;
use App\Http\Controllers\Api\WeatherReportsController;
use Illuminate\Support\Facades\Route;

Route::get('/weather-reports', [WeatherReportsController::class, 'index']);
Route::post('/track', [TrackController::class, 'store']);
