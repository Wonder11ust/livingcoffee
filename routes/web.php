<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoffeeController;

Route::get('/', function () {
    return view('welcome');
});

// Coffee routes
Route::get('/coffees', [CoffeeController::class, 'index']);
Route::get('/coffees/create', [CoffeeController::class, 'create']);
Route::post('/coffees', [CoffeeController::class, 'store'])->name('coffee.store');

// WebSocket test routes
Route::post('/kasih-kopi', [CoffeeController::class, 'kasihKopi']);
Route::post('/test-notification', [CoffeeController::class, 'testNotification']);
Route::post('/broadcast-custom', [CoffeeController::class, 'broadcastCustomMessage']);

// API routes
Route::get('/api/coffee-stats', [CoffeeController::class, 'getStats']);

// Debug route
Route::get('/debug-pusher', function () {
    return view('debug-pusher');
});