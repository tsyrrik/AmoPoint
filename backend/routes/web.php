<?php

use App\Http\Controllers\Admin\StatsController;
use App\Http\Controllers\TrackerScriptController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tracker.js', TrackerScriptController::class);

Route::get('/admin/stats', StatsController::class)
    ->middleware(['auth'])
    ->name('admin.stats');

require __DIR__.'/auth.php';
