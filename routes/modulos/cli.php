<?php

use App\Http\Controllers\Modulos\CLI\NotaEvolucionController;
use App\Http\Controllers\Modulos\CLI\PlanTratamientoController;
use App\Http\Controllers\Modulos\CLI\SesionController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:clinical,read'])
    ->prefix('CLI')
    ->name('CLI.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'cli'])->name('dashboard');

        Route::resource('Sesiones', SesionController::class);

        Route::resource('Planes', PlanTratamientoController::class);
        Route::post('Planes/{plane}/approve', [PlanTratamientoController::class, 'approve'])
            ->name('Planes.approve');

        Route::resource('Notas', NotaEvolucionController::class)->except(['destroy']);
        Route::post('Notas/{nota}/sign', [NotaEvolucionController::class, 'sign'])
            ->name('Notas.sign');
    });
