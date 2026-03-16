<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperheroController; 

Route::get('/', function () {
    return view('welcome');
});

// Sintaxis moderna para Laravel 8+
Route::resource('superheroes', SuperheroController::class);