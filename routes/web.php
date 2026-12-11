<?php

use App\Http\Controllers\PerformanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/kontakt', function () {
    return view('kontakt');
});

Route::get('/o-divadle', function () {
    return view('o-divadle');
});

Route::get('/predstaveni', [PerformanceController::class, 'index']);
Route::get('/predstaveni/{performance}', [PerformanceController::class, 'show']);

Route::get('/herci', function () {
    return view('herci.index');
});
