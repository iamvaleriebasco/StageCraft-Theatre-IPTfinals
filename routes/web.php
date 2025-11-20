<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayController;
use App\Http\Controllers\ActorController;
use App\Http\Controllers\PerformanceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('landing');
})->name('landing');

//resource routes
Route::resource('plays', PlayController::class);
Route::resource('actors', ActorController::class);
Route::resource('performances', PerformanceController::class);

//static page
Route::view('/about','about')->name('about');

