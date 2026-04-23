<?php

use App\Http\Controllers\Modulos\MED\AtencionPersonalController;
use App\Http\Controllers\Modulos\MED\HistoriaClinicaController;
use App\Http\Controllers\Modulos\MED\MedicamentoControladoController;
use App\Http\Controllers\Modulos\MED\NotaEvolucionController;
use App\Http\Controllers\Modulos\MED\ReferenciaMedicaController;
use App\Http\Controllers\Modulos\MED\SignosVitalesController;
use App\Http\Controllers\Modulos\MED\ValoracionMedicaController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'module:medical,read'])
    ->prefix('MED')
    ->name('MED.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'med'])->name('dashboard');

        Route::resource('SignosVitales', SignosVitalesController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('ValoracionMedica', ValoracionMedicaController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::post('ValoracionMedica/{valoracion_medica}/seguimiento', [ValoracionMedicaController::class, 'storeSeguimiento'])
            ->name('ValoracionMedica.seguimiento.store');

        Route::resource('HistoriaClinica', HistoriaClinicaController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('NotaEvolucion', NotaEvolucionController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('MedicamentoControlado', MedicamentoControladoController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('ReferenciaMedica', ReferenciaMedicaController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('AtencionPersonal', AtencionPersonalController::class)
            ->only(['index', 'create', 'store', 'show']);
    });
