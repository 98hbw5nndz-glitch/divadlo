<?php

use App\Http\Controllers\ActorController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\ShowingController;
use App\Models\Showing;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // tři nejbližší termíny představení
    $showings = Showing::where('starts_at', '>=', now())->orderBy('starts_at')->take(3)->get();

    return view('welcome', ['showings' => $showings]);
});

Route::get('/kontakt', function () {
    return view('kontakt');
});

Route::get('/o-divadle', function () {
    return view('o-divadle');
});

Route::get('/program', [ShowingController::class, 'index']);
Route::get('/objednavka/{showing}', [OrderController::class, 'create']);
Route::post('/objednavka/{showing}', [OrderController::class, 'store']);
Route::get('/objednavky', [OrderController::class, 'index']);

Route::get('/predstaveni', [PerformanceController::class, 'index']);
Route::get('/predstaveni/{performance}', [PerformanceController::class, 'show']);

Route::get('/herci', [ActorController::class, 'index']);
Route::get('/herci/{actor}', [ActorController::class, 'show']);
