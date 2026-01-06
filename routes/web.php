<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\MealController;
use App\Models\Exercise;
use App\Models\Food;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return "yeni rota test";
});

Route::resource("customers", CustomerController::class); 
Route::resource("exercises", ExerciseController::class);
Route::resource("foods", FoodController::class);   
Route::resource("meals", MealController::class);
Route::resource("activities", ActivityController::class);

