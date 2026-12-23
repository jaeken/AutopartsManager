<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\SupplierController;


Route::get('/', [DashboardController::class, 'index'])->name('home');

// Parts
Route::get('/parts', [PartController::class, 'index'])
    ->name('parts.index');

Route::get('/parts/create', [PartController::class, 'create'])
    ->name('parts.create');

Route::post('/parts', [PartController::class, 'store'])
    ->name('parts.store');

Route::get('/parts/{id}', [PartController::class, 'show'])
    ->whereNumber('id')
    ->name('parts.show');

Route::get('/parts/{id}/edit', [PartController::class, 'edit'])
    ->whereNumber('id')
    ->name('parts.edit');

Route::put('/parts/{id}', [PartController::class, 'update'])
    ->whereNumber('id')
    ->name('parts.update');

Route::delete('/parts/{id}', [PartController::class, 'destroy'])
    ->whereNumber('id')
    ->name('parts.destroy');

// Categories
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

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
// Suppliers
Route::get('/suppliers', [SupplierController::class, 'index'])
    ->name('suppliers.index');

Route::get('/suppliers/create', [SupplierController::class, 'create'])
    ->name('suppliers.create');

Route::post('/suppliers', [SupplierController::class, 'store'])
    ->name('suppliers.store');

Route::get('/suppliers/{id}', [SupplierController::class, 'show'])
    ->whereNumber('id')
    ->name('suppliers.show');

Route::get('/suppliers/{id}/edit', [SupplierController::class, 'edit'])
    ->whereNumber('id')
    ->name('suppliers.edit');

Route::put('/suppliers/{id}', [SupplierController::class, 'update'])
    ->whereNumber('id')
    ->name('suppliers.update');

Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])
    ->whereNumber('id')
    ->name('suppliers.destroy');
