<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BicicletaController;

Route::get('/', [BicicletaController::class, 'index'])->name('bicicletas.index');
Route::get('/bicicletas/{id}', [BicicletaController::class, 'show'])->name('bicicletas.show');
