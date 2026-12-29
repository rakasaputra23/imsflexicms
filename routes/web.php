<?php

use App\Http\Controllers\CareerController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/karir/{slug}', [CareerController::class, 'show'])->name('career.show');

Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/preview/{page}', [PageController::class, 'preview'])->name('pages.preview');

// Catch-all untuk halaman dinamis. Harus paling bawah.
// Lookahead mencegah route ini menimpa /admin milik Filament.
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '(?!admin$)[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('pages.show');
