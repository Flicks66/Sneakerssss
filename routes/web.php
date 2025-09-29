<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Homepage
Route::get('/', [PageController::class, 'home'])->name('home');

// Verkopers
Route::get('/verkopers', [PageController::class, 'index'])->name('verkopers.index');
Route::post('/verkopers', [PageController::class, 'storeSneaker'])->name('verkopers.store');
Route::get('/verkopers/{sneaker}/edit', [PageController::class, 'editSneaker'])->name('verkopers.edit');
Route::put('/verkopers/{sneaker}', [PageController::class, 'updateSneaker'])->name('verkopers.update');
Route::delete('/verkopers/{sneaker}', [PageController::class, 'destroy'])->name('verkopers.destroy');

