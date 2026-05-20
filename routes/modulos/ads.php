<?php

use App\Http\Controllers\Modulos\ADS\AdmisionController;
use App\Http\Controllers\Modulos\ADS\CitasController;
use App\Http\Controllers\Modulos\ADS\EgresoController;
use App\Http\Controllers\Modulos\ADS\PacienteController;
use App\Http\Controllers\Modulos\ADS\RequisicionController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use App\Http\Controllers\Modulos\Shared\JefeIncidenciaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:admissions,read'])
    ->prefix('ADS')
    ->name('ADS.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'ads'])->name('dashboard');

        Route::resource('Pacientes', PacienteController::class)
            ->parameters(['Pacientes' => 'paciente']);

        Route::group([], function () {
            // Búsqueda AJAX (debe ir antes del resource para no colisionar)
            Route::get('Admisiones/buscar', [AdmisionController::class, 'buscarPorNombre'])
                ->name('Admisiones.buscar');

            Route::get('Admisiones/estadisticas', [AdmisionController::class, 'estadisticas'])
                ->name('Admisiones.estadisticas');

            // Rutas de socioeconómico (deben ir ANTES del resource)
            Route::get('Admisiones/{idLlamada}/socioeconomico/crear', [AdmisionController::class, 'createSocioeconomico'])
                ->name('Admisiones.socioeconomico.crear');
            Route::post('Admisiones/{idLlamada}/socioeconomico', [AdmisionController::class, 'storeSocioeconomico'])
                ->name('Admisiones.socioeconomico.store');
            Route::get('Admisiones/{idLlamada}/socioeconomico/editar', [AdmisionController::class, 'editSocioeconomico'])
                ->name('Admisiones.socioeconomico.editar');
            Route::put('Admisiones/{idLlamada}/socioeconomico/actualizar', [AdmisionController::class, 'updateSocioeconomico'])
                ->name('Admisiones.socioeconomico.actualizar');

            // Editar / actualizar registro de llamada
            Route::get('Admisiones/{idLlamada}/editar', [AdmisionController::class, 'editLlamada'])
                ->name('Admisiones.editLlamada');
            Route::put('Admisiones/{idLlamada}/actualizar', [AdmisionController::class, 'updateLlamada'])
                ->name('Admisiones.updateLlamada');

            // Rutas de PDF (deben ir ANTES del resource)
            Route::get('Admisiones/{idLlamada}/pdf-llamada', [AdmisionController::class, 'pdfLlamada'])
                ->name('Admisiones.pdf.llamada');
            Route::get('Admisiones/{idLlamada}/pdf-socioeconomico', [AdmisionController::class, 'pdfSocioeconomico'])
                ->name('Admisiones.pdf.socioeconomico');

            // Consentimiento informado (NOM-004-SSA3 §7.1) — solo etapa 7
            Route::get('Admisiones/{idLlamada}/consentimiento/crear', [AdmisionController::class, 'createConsentimiento'])
                ->name('Admisiones.consentimiento.crear');
            Route::post('Admisiones/{idLlamada}/consentimiento', [AdmisionController::class, 'storeConsentimiento'])
                ->name('Admisiones.consentimiento.store');
            Route::get('Admisiones/{idLlamada}/consentimiento/pdf', [AdmisionController::class, 'pdfConsentimiento'])
                ->name('Admisiones.consentimiento.pdf');

            Route::resource('Admisiones', AdmisionController::class)->except(['show']);

            // Show con UUID (después del resource para evitar capturar 'create')
            Route::get('Admisiones/{id}', [AdmisionController::class, 'show'])
                ->name('Admisiones.show')
                ->where('id', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}');

            //Route::resource('Admisiones', AdmisionController::class)->except(['show']);

            // Panel de estadísticas (referenciado en sidebar como ADS.Estadisticas.index)
            Route::get('Estadisticas', [AdmisionController::class, 'estadisticas'])
                ->name('Estadisticas.index');

            // Etapas del proceso de admisión
            Route::post('Admisiones/{idLlamada}/avanzar-etapa', [AdmisionController::class, 'avanzarEtapa'])
                ->name('Admisiones.avanzarEtapa');
            Route::patch('Admisiones/{idLlamada}/redireccionar', [AdmisionController::class, 'redireccionarAspirante'])
                ->name('Admisiones.redireccionar');
            Route::post('Admisiones/{idLlamada}/renotificar-medico', [AdmisionController::class, 'renotificarMedico'])
                ->name('Admisiones.renotificarMedico');
            Route::patch('Admisiones/{idLlamada}/llegada', [AdmisionController::class, 'registrarLlegada'])
                ->name('Admisiones.registrarLlegada');

            Route::get('Citas', [CitasController::class, 'index'])->name('Citas.index');
            Route::post('Citas', [CitasController::class, 'store'])->name('Citas.store');
            Route::patch('Citas/{cita}/status', [CitasController::class, 'updateStatus'])->name('Citas.updateStatus');
            Route::patch('Citas/{cita}/reprogramar', [CitasController::class, 'reprogramar'])->name('Citas.reprogramar');
            Route::patch('Citas/acuerdo/{idLlamada}/cumplido', [CitasController::class, 'marcarAcuerdoCumplido'])->name('Citas.acuerdoCumplido');

            Route::get('AvisosPasados', [CitasController::class, 'avisosPasados'])->name('AvisosPasados.index');

            Route::post('Visitas', [CitasController::class, 'storeVisita'])->name('Visitas.store');
            Route::patch('Visitas/{visita}/salida', [CitasController::class, 'marcarSalidaVisita'])->name('Visitas.salida');

            Route::resource('Requisiciones', RequisicionController::class)
                ->only(['index', 'create', 'store', 'show'])
                ->parameters(['Requisiciones' => 'requisicion']);

            Route::post('Requisiciones/{requisicion}/aprobar', [RequisicionController::class, 'approve'])
                ->name('Requisiciones.approve');
            Route::post('Requisiciones/{requisicion}/rechazar', [RequisicionController::class, 'reject'])
                ->name('Requisiciones.reject');

            Route::post('Suministros/quick-store', [RequisicionController::class, 'quickStoreSuministro'])
                ->name('Suministros.quickStore');

            // Incidencias del personal — solo para la Jefa de Admisiones (ver shared/JefeIncidenciaController)
            Route::resource('Incidencias', JefeIncidenciaController::class)
                ->only(['index', 'create', 'store', 'show', 'destroy'])
                ->parameters(['Incidencias' => 'incidencia']);
            Route::post('Incidencias/{incidencia}/justificar', [JefeIncidenciaController::class, 'justificar'])
                ->name('Incidencias.justificar');

            // Egresos de pacientes
            Route::get('Egresos/buscar', [EgresoController::class, 'buscarPaciente'])
                ->name('Egresos.buscar');
            Route::patch('Egresos/camas/{idCama}/estado', [EgresoController::class, 'setCamaEstado'])
                ->name('Egresos.camas.estado');
            Route::resource('Egresos', EgresoController::class)
                ->only(['index', 'create', 'store', 'show'])
                ->parameters(['Egresos' => 'egreso']);
            Route::post('Egresos/{egreso}/readmitir', [EgresoController::class, 'readmitir'])
                ->name('Egresos.readmitir');
        });
    });
