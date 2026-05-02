<?php

use App\Http\Controllers\Modulos\CLI\AgendaController;
use App\Http\Controllers\Modulos\CLI\CalendarioController;
use App\Http\Controllers\Modulos\CLI\ExpedienteController;
use App\Http\Controllers\Modulos\CLI\NotaEvolucionController;
use App\Http\Controllers\Modulos\CLI\PlanTratamientoController;
use App\Http\Controllers\Modulos\CLI\RequisicionCliController;
use App\Http\Controllers\Modulos\CLI\RequisicionTerController;
use App\Http\Controllers\Modulos\CLI\SesionController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'module:clinical,read'])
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

        Route::resource('Requisiciones', RequisicionCliController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('TerRequisiciones', RequisicionTerController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['TerRequisiciones' => 'requisicion']);

        Route::get('Agenda', [AgendaController::class, 'index'])->name('Agenda.index');

        Route::get('Calendario/eventos', [CalendarioController::class, 'eventos'])->name('Calendario.eventos');
        Route::post('Calendario', [CalendarioController::class, 'store'])->name('Calendario.store');
        Route::post('Calendario/{actividad}/approve', [CalendarioController::class, 'approve'])->name('Calendario.approve');
        Route::post('Calendario/{actividad}/reject',  [CalendarioController::class, 'reject'])->name('Calendario.reject');
        Route::delete('Calendario/{actividad}', [CalendarioController::class, 'destroy'])->name('Calendario.destroy');
    });
