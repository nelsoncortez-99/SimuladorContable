<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EjercicioController;



Route::get('/', [EjercicioController::class, 'index'])
    ->name('ejercicios.index');

Route::post('/ejercicios/evaluar', [EjercicioController::class, 'evaluar'])
    ->name('ejercicios.evaluar');