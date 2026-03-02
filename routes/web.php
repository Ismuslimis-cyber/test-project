<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CatalogController;

Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/category/{id}', [CatalogController::class, 'index'])->name('catalog.category');
Route::get('/product/{id}', [CatalogController::class, 'show'])->name('catalog.product');
