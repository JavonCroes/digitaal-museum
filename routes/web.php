<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExpositionController;
use App\Http\Controllers\QuizController;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Lijsten
Route::get('/geschiedenis', [ExpositionController::class, 'showHistory'])->name('geschiedenis');
Route::get('/figuren',      [ExpositionController::class, 'showFigures'])->name('figuren');
Route::get('/gevechten',    [ExpositionController::class, 'showBattles'])->name('gevechten');

// Detail (supports id OR slug because controller resolves both)
Route::get('/expositie/{key}', [ExpositionController::class, 'show'])->name('expositie.show');

// Quiz (controller expects $key)
Route::post('/quiz/start/{key}',  [QuizController::class, 'start'])->name('quiz.start');
Route::post('/quiz/submit/{key}', [QuizController::class, 'submit'])->name('quiz.submit');

require __DIR__.'/auth.php';
