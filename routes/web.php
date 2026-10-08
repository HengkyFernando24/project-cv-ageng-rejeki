<?php

use Illuminate\Support\Facades\Route;

// Baris ini sangat penting untuk Vue Router (Single Page Application)
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');