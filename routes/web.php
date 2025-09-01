<?php

use Illuminate\Support\Facades\Route;

// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Rankings
Route::get('/rankings', function () {
    return view('rankings');
})->name('rankings');

// Events
Route::get('/events', function () {
    return view('events');
})->name('events');

// News
Route::get('/news', function () {
    return view('news');
})->name('news');

// Athletes
Route::get('/athletes', function () {
    return view('athletes');
})->name('athletes');

// Videos
Route::get('/videos', function () {
    return view('videos');
})->name('videos');
