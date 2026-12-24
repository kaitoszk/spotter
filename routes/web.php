<?php

use App\Http\Controllers\BodyWeightController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PersonalRecordController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutSetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// 各機能のルートはこの下に追記する
Route::resource('body-weights', BodyWeightController::class)->except('show');
Route::resource('exercises', ExerciseController::class)->except('show');
Route::resource('workouts', WorkoutController::class);
Route::resource('workouts.sets', WorkoutSetController::class)->shallow()->only(['store', 'edit', 'update', 'destroy']);
Route::resource('personal-records', PersonalRecordController::class)->only('index');
