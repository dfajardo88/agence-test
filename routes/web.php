<?php

use App\Http\Controllers\ConsultoresController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('consultores', [ConsultoresController::class,'index'])->middleware(['auth'])->name('consultores');
Route::post('consultores/reporte', [ConsultoresController::class,'generarReporte'])->middleware(['auth'])->name('consultores.reporte');
Route::post('consultores/grafico', [ConsultoresController::class,'generarGrafico'])->middleware(['auth'])->name('consultores.grafico');
Route::post('consultores/pizza', [ConsultoresController::class,'generarPizza'])->middleware(['auth'])->name('consultores.pizza');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
