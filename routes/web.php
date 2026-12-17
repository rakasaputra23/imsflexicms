<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/preview/{page}', [PageController::class, 'preview'])->name('pages.preview');

// Catch-all untuk halaman dinamis. Harus paling bawah.
// Lookahead mencegah route ini menimpa /admin milik Filament.
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '(?!admin$)[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('pages.show');
