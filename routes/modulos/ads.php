<?php

use App\Http\Controllers\Modulos\ADS\AdmisionController;
use App\Http\Controllers\Modulos\ADS\CitasController;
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
            // Búsqueda AJAX (debe ir antes del resource para no colisionar)
            Route::get('Admisiones/buscar', [AdmisionController::class, 'buscarPorNombre'])
                ->name('Admisiones.buscar');

            // Rutas de socioeconómico (deben ir ANTES del resource)
            Route::get('Admisiones/{idLlamada}/socioeconomico/crear', [AdmisionController::class, 'createSocioeconomico'])
                ->name('Admisiones.socioeconomico.crear');
            Route::post('Admisiones/{idLlamada}/socioeconomico', [AdmisionController::class, 'storeSocioeconomico'])
                ->name('Admisiones.socioeconomico.store');

            // Rutas de PDF (deben ir ANTES del resource)
            Route::get('Admisiones/{idLlamada}/pdf-llamada', [AdmisionController::class, 'pdfLlamada'])
                ->name('Admisiones.pdf.llamada');
            Route::get('Admisiones/{idLlamada}/pdf-socioeconomico', [AdmisionController::class, 'pdfSocioeconomico'])
                ->name('Admisiones.pdf.socioeconomico');

            // Show con UUID (antes del resource para evitar model binding de Admission)
            Route::get('Admisiones/{id}', [AdmisionController::class, 'show'])
                ->name('Admisiones.show');

            Route::resource('Admisiones', AdmisionController::class)->except(['show']);

            Route::get('Citas', [CitasController::class, 'index'])->name('Citas.index');
            Route::post('Citas', [CitasController::class, 'store'])->name('Citas.store');
            Route::patch('Citas/{cita}/status', [CitasController::class, 'updateStatus'])->name('Citas.updateStatus');
        });
    });
