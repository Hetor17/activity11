<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/stadiums', function () {
    return view('stadiums');
})->name('stadiums');

Route::get('/tactics', function () {
    return view('tactics');
})->name('tactics');