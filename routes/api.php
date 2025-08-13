<?php

use App\Http\Controllers\CoffeeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/coffees',[CoffeeController::class,'getAllCoffees']);
Route::post('/coffees',[CoffeeController::class,'storeData']);