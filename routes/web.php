<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/authors', [\App\Http\Controllers\AuthorsController::class, 'index']);
Route::resource('profiles', \App\Http\Controllers\ProfileController::class);
Route::resource('animals', \App\Http\Controllers\AnimalController::class);
Route::resource('categories', \App\Http\Controllers\CategoryController::class);
Route::resource('adoptions', \App\Http\Controllers\AdoptionController::class);
