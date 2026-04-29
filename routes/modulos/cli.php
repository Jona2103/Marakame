<?php

use App\Http\Controllers\Modulos\CLI\ExpedienteController;
use App\Http\Controllers\Modulos\CLI\NotaEvolucionController;
use App\Http\Controllers\Modulos\CLI\PlanTratamientoController;
use App\Http\Controllers\Modulos\CLI\RequisicionCliController;
use App\Http\Controllers\Modulos\CLI\SesionController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:clinical,read'])
    ->prefix('CLI')
    ->name('CLI.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'cli'])->name('dashboard');

        Route::resource('Expedientes', ExpedienteController::class)->only(['index', 'show']);
        Route::post('Expedientes/{uuid}/asignar', [ExpedienteController::class, 'asignar'])
            ->name('Expedientes.asignar');
        Route::post('Expedientes/{uuid}/extender', [ExpedienteController::class, 'extender'])
            ->name('Expedientes.extender');

        Route::resource('Sesiones', SesionController::class);

        Route::resource('Planes', PlanTratamientoController::class)
            ->parameters(['Planes' => 'plane']);
        Route::match(['POST', 'PATCH'], 'Planes/{plane}/approve', [PlanTratamientoController::class, 'approve'])
            ->name('Planes.approve');
        Route::get('Planes/{plane}/pdf', [PlanTratamientoController::class, 'pdf'])
            ->name('Planes.pdf');

        Route::resource('Notas', NotaEvolucionController::class)->except(['destroy']);
        Route::post('Notas/{nota}/sign', [NotaEvolucionController::class, 'sign'])
            ->name('Notas.sign');

        Route::resource('Requisiciones', RequisicionCliController::class)
            ->only(['index', 'create', 'store', 'show']);
    });
