<?php

use App\Http\Controllers\BodyWeightController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// 各機能のルートはこの下に追記する
Route::resource('body-weights', BodyWeightController::class)->except('show');
Route::resource('exercises', ExerciseController::class)->except('show');
Route::resource('workouts', WorkoutController::class);
