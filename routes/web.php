<?php

use App\Http\Controllers\PredictionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PredictionController::class, 'index'])->name('home');
Route::post('/predict', [PredictionController::class, 'predict'])->name('predict');
Route::get('/history', [PredictionController::class, 'history'])->name('history');
Route::delete('/history/{prediction}', [PredictionController::class, 'destroy'])->name('history.destroy');