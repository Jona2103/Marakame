<?php

use App\Http\Controllers\Modulos\CLI\NotificacionIngresoController;
use App\Http\Controllers\Modulos\MED\BitacoraMedicaController;
use App\Http\Controllers\Modulos\MED\AtencionPersonalController;
use App\Http\Controllers\Modulos\MED\RequisicionController;
use App\Http\Controllers\Modulos\MED\AvisosMedicosController;
use App\Http\Controllers\Modulos\MED\HistoriaClinicaController;
use App\Http\Controllers\Modulos\MED\MedicamentoControladoController;
use App\Http\Controllers\Modulos\MED\NotaEvolucionController;
use App\Http\Controllers\Modulos\MED\ProtocoloDesintoxicacionController;
use App\Http\Controllers\Modulos\MED\ReferenciaMedicaController;
use App\Http\Controllers\Modulos\MED\SignosVitalesController;
use App\Http\Controllers\Modulos\MED\ValoracionMedicaController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use App\Http\Controllers\Modulos\Shared\JefeIncidenciaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:medical,read'])
    ->prefix('MED')
    ->name('MED.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'med'])->name('dashboard');

        Route::resource('SignosVitales', SignosVitalesController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('ValoracionMedica', ValoracionMedicaController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['ValoracionMedica' => 'valoracion_medica']);

        Route::get('ValoracionMedica/{valoracion_medica}/redireccion', [ValoracionMedicaController::class, 'redireccion'])
            ->name('ValoracionMedica.redireccion');

        Route::post('ValoracionMedica/{valoracion_medica}/seguimiento', [ValoracionMedicaController::class, 'storeSeguimiento'])
            ->name('ValoracionMedica.seguimiento.store');

        Route::resource('HistoriaClinica', HistoriaClinicaController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
            ->parameters(['HistoriaClinica' => 'historia_clinica']);

        Route::get('HistoriaClinica/{historia_clinica}/pdf', [HistoriaClinicaController::class, 'pdf'])
            ->name('HistoriaClinica.pdf');

        Route::resource('NotaEvolucion', NotaEvolucionController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['NotaEvolucion' => 'nota']);

        Route::get('NotaEvolucion/{nota}/pdf', [NotaEvolucionController::class, 'pdf'])
            ->name('NotaEvolucion.pdf');

        Route::get('InventarioMedico/{InventarioMedico}/kardex', [App\Http\Controllers\Modulos\MED\InventarioMedicoController::class, 'kardex'])->name('InventarioMedico.kardex');
        Route::post('InventarioMedico/{InventarioMedico}/movimiento', [App\Http\Controllers\Modulos\MED\InventarioMedicoController::class, 'storeMovimiento'])->name('InventarioMedico.movimiento.store');
        Route::get('InventarioMedico/dispensar', [App\Http\Controllers\Modulos\MED\DispensacionMaterialController::class, 'create'])->name('InventarioMedico.dispense.create');
        Route::post('InventarioMedico/dispensar', [App\Http\Controllers\Modulos\MED\DispensacionMaterialController::class, 'store'])->name('InventarioMedico.dispense.store');
        
        Route::resource('InventarioMedico', App\Http\Controllers\Modulos\MED\InventarioMedicoController::class)
            ->parameters(['InventarioMedico' => 'InventarioMedico']);

        Route::resource('MedicamentoControlado', MedicamentoControladoController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('ReferenciaMedica', ReferenciaMedicaController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('AtencionPersonal', AtencionPersonalController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::resource('Detox', ProtocoloDesintoxicacionController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['Detox' => 'detox']);

        Route::patch('Detox/{detox}/completar', [ProtocoloDesintoxicacionController::class, 'completar'])
            ->name('Detox.completar');

        Route::patch('Detox/{detox}/nicotina', [ProtocoloDesintoxicacionController::class, 'actualizarNicotina'])
            ->name('Detox.nicotina');

        // ── Bitácora Médica (CU-18) ──────────────────────────────
        Route::resource('BitacoraMedica', BitacoraMedicaController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
            ->parameters(['BitacoraMedica' => 'bitacoraMedica']);

        Route::get('AvisosMedicos', [AvisosMedicosController::class, 'index'])->name('AvisosMedicos.index');
        Route::post('AvisosMedicos/{idAviso}/resolver', [AvisosMedicosController::class, 'resolver'])->name('AvisosMedicos.resolver');

        Route::get('NotificacionesEnfermero/pendientes', [NotificacionIngresoController::class, 'pendientesJefeMedico'])
            ->name('NotificacionesEnfermero.pendientes');
        Route::post('NotificacionesEnfermero/{id}/marcar-leida', [NotificacionIngresoController::class, 'marcarLeida'])
            ->name('NotificacionesEnfermero.marcarLeida');

        Route::resource('Requisiciones', RequisicionController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->parameters(['Requisiciones' => 'requisicion']);

        Route::post('Requisiciones/{requisicion}/aprobar', [RequisicionController::class, 'approve'])
            ->name('Requisiciones.approve');

        Route::post('Requisiciones/{requisicion}/rechazar', [RequisicionController::class, 'reject'])
            ->name('Requisiciones.reject');

        Route::post('Suministros/quick-store', [RequisicionController::class, 'quickStoreSuministro'])
            ->name('Suministros.quickStore');

        // Incidencias del personal — solo para el Jefe Médico (ver shared/JefeIncidenciaController)
        Route::resource('Incidencias', JefeIncidenciaController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->parameters(['Incidencias' => 'incidencia']);
        Route::post('Incidencias/{incidencia}/justificar', [JefeIncidenciaController::class, 'justificar'])
            ->name('Incidencias.justificar');
    });
