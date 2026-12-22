<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

// Temporary list views for the layout exercise. Replace each with a controller later.
Route::view('/parts', 'parts.index')->name('parts.index');
Route::view('/categories', 'categories.index')->name('categories.index');
Route::view('/suppliers', 'suppliers.index')->name('suppliers.index');
