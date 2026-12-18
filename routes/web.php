<?php

use App\Http\Controllers\BodyWeightController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// 各機能のルートはこの下に追記する
Route::resource('body-weights', BodyWeightController::class)->except('show');
