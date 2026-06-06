<?php

use App\Http\Controllers\FoodController;
// use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/foods', [FoodController::class, 'index']);
Route::post('/foods', [FoodController::class, 'store']);
Route::get('/foods/{food}', [FoodController::class, 'show']);
Route::put('/foods/{food}', [FoodController::class, 'update']);

Route::get('/foods/search', [FoodController::class, 'search']);
Route::get('/foods/trashed', [FoodController::class, 'trashed']);
Route::delete('/foods/{food}', [FoodController::class, 'destroy']);

Route::patch('/foods/{id}/restore', [FoodController::class, 'restore']);
Route::delete('/foods/{id}/force', [FoodController::class, 'forceDelete']);



