<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduktController;

Route::get('/', [ProduktController::class, 'index']);
Route::get('/produkte', [ProduktController::class, 'index'])->name('produkte.index');
Route::get('/produkte/create', [ProduktController::class, 'create'])->name('produkte.create');
Route::post('/produkte', [ProduktController::class, 'store'])->name('produkte.store');
Route::get('/produkte/{id}/edit', [ProduktController::class, 'edit'])->name('produkte.edit');
Route::put('/produkte/{id}', [ProduktController::class, 'update'])->name('produkte.update');
Route::delete('/produkte/{id}', [ProduktController::class, 'destroy'])->name('produkte.destroy');