<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegaloController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['horario'])->group(function () {
    Route::get('/regalos', [RegaloController::class, 'index'])->name('regalos.index');
    Route::get('/regalos/create', [RegaloController::class, 'create'])->name('regalos.create');
    Route::post('/regalos', [RegaloController::class, 'store'])->name('regalos.store');
    Route::get('/regalos/{id}', [RegaloController::class, 'show'])->name('regalos.show');
    Route::get('/regalos/{id}/edit', [RegaloController::class, 'edit'])->name('regalos.edit');
    Route::put('/regalos/{id}', [RegaloController::class, 'update'])->name('regalos.update');
    Route::delete('/regalos/{id}', [RegaloController::class, 'destroy'])->name('regalos.destroy');
});