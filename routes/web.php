<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;


Route::get('/', function () {
    return view('home');
})->name('home');

// Temporary list views for the layout exercise. Replace each with a controller later.
Route::view('/parts', 'parts.index')->name('parts.index');
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');
Route::view('/suppliers', 'suppliers.index')->name('suppliers.index');
Route::get('/categories/create', [CategoryController::class, 'create'])
    ->name('categories.create');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
    ->whereNumber('id')
    ->name('categories.edit');

Route::put('/categories/{id}', [CategoryController::class, 'update'])
    ->whereNumber('id')
    ->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
    ->whereNumber('id')
    ->name('categories.destroy');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])
    ->whereNumber('id')
    ->name('categories.show');