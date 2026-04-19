<?php

use App\Http\Controllers\Modulos\ADS\AdmisionController;
use App\Http\Controllers\Modulos\ADS\PacienteController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])
    ->prefix('ADS')
    ->name('ADS.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'ads'])->name('dashboard');

        Route::resource('Pacientes', PacienteController::class);

        Route::middleware('module:admissions,read')->group(function () {
            Route::resource('Admisiones', AdmisionController::class);
        });
    });
