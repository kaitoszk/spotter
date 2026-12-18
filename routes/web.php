<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// 各機能のルートはこの下に追記する
Route::resource('body-weights', App\Http\Controllers\BodyWeightController::class)->except('show');
