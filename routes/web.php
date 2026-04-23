<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.home');
})->name('home');

Route::get('/wisata', function () {
    return view('user.wisata');
})->name('wisata');