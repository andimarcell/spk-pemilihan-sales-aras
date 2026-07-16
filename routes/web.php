<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RankingController;


Route::get('/', [RankingController::class, 'index'])->name('home');
Route::post('/simpan', [RankingController::class, 'store'])->name('sales.simpan');
Route::post('/hitung', [RankingController::class, 'hitung'])->name('sales.hitung');