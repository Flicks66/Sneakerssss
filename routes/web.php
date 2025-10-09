<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactpersoonController;

// Homepage
Route::get('/', [PageController::class, 'home'])->name('home');

// Verkopers
Route::get('/verkopers', [PageController::class, 'index'])->name('verkopers.index');
Route::post('/verkopers', [PageController::class, 'storeSneaker'])->name('verkopers.store');
Route::get('/verkopers/{sneaker}/edit', [PageController::class, 'editSneaker'])->name('verkopers.edit');
Route::put('/verkopers/{sneaker}', [PageController::class, 'updateSneaker'])->name('verkopers.update');
Route::delete('/verkopers/{sneaker}', [PageController::class, 'destroy'])->name('verkopers.destroy');

// Contactpersonen koppelen aan verkopers
Route::get('/verkopers/{sneaker}/contactpersonen', [PageController::class, 'manageContactpersonen'])->name('verkopers.manageContactpersonen');
Route::post('/verkopers/{sneaker}/contactpersonen', [PageController::class, 'storeContactpersonen'])->name('verkopers.storeContactpersonen');
Route::delete('/verkopers/{sneaker}/contactpersonen/{contactpersoon}', [PageController::class, 'detachContactpersoon'])->name('verkopers.detachContactpersoon');

// Contact routes
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact-admin', [ContactController::class, 'admin'])->name('contact.admin');
Route::patch('/contact/{contact}/status', [ContactController::class, 'updateStatus'])->name('contact.updateStatus');

// Contactpersonen routes
Route::get('/contactpersonen', [ContactpersoonController::class, 'index'])->name('contactpersonen.index');
Route::get('/contactpersonen/create', [ContactpersoonController::class, 'create'])->name('contactpersonen.create');
Route::post('/contactpersonen', [ContactpersoonController::class, 'store'])->name('contactpersonen.store');
Route::get('/contactpersonen/{contactpersoon}/edit', [ContactpersoonController::class, 'edit'])->name('contactpersonen.edit');
Route::put('/contactpersonen/{contactpersoon}', [ContactpersoonController::class, 'update'])->name('contactpersonen.update');
Route::delete('/contactpersonen/{contactpersoon}', [ContactpersoonController::class, 'destroy'])->name('contactpersonen.destroy');

