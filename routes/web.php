<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/nosotros', [PageController::class, 'about'])->name('about');
Route::get('/contacto', [PageController::class, 'contact'])->name('contact');

Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/productos/{slug}', [CatalogController::class, 'show'])->name('catalog.show');