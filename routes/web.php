<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExpositionController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\AdminController;


// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Algemene Geschiedenis
Route::get('/geschiedenis', [ExpositionController::class, 'showHistory'])->name('geschiedenis');

// Historische Figuren
Route::get('/figuren', [ExpositionController::class, 'showFigures'])->name('figuren');

// Gevechten / Slagen
Route::get('/gevechten', [ExpositionController::class, 'showBattles'])->name('gevechten');

// Individuele Expositiepagina
Route::get('/expositie/{id}', [ExpositionController::class, 'show'])->name('expositie.show');



require __DIR__.'/auth.php';

// Admin routes (authenticated + admin-only)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('expositions', AdminController::class)->except(['show']);
});

// AI-Gids route
Route::post('/ai/ask', [AIController::class, 'ask'])->name('ai.ask');
