<?php

use App\Http\Controllers\Modulos\CLI\AgendaController;
use App\Http\Controllers\Modulos\CLI\InventarioPertenenciasController;
use App\Http\Controllers\Modulos\CLI\CalendarioController;
use App\Http\Controllers\Modulos\CLI\ExpedienteController;
use App\Http\Controllers\Modulos\CLI\NotaEvolucionController;
use App\Http\Controllers\Modulos\CLI\NotificacionIngresoController;
use App\Http\Controllers\Modulos\CLI\PlanTratamientoController;
use App\Http\Controllers\Modulos\CLI\RequisicionCliController;
use App\Http\Controllers\Modulos\CLI\RequisicionTerController;
use App\Http\Controllers\Modulos\CLI\SesionController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use App\Http\Controllers\Modulos\Shared\JefeIncidenciaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:clinical,read'])
    ->prefix('CLI')
    ->name('CLI.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'cli'])->name('dashboard');

        Route::resource('Expedientes', ExpedienteController::class)->only(['index', 'show']);
        Route::post('Expedientes/{uuid}/asignar', [ExpedienteController::class, 'asignar'])
            ->name('Expedientes.asignar');
        Route::post('Expedientes/{uuid}/asignar-consejero', [ExpedienteController::class, 'asignarConsejero'])
            ->name('Expedientes.asignarConsejero');
        Route::post('Expedientes/{uuid}/extender', [ExpedienteController::class, 'extender'])
            ->name('Expedientes.extender');

        Route::resource('Sesiones', SesionController::class);
        Route::get('Sesiones/{uuid}/pdf', [SesionController::class, 'pdf'])->name('Sesiones.pdf');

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
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->parameters(['Requisiciones' => 'requisicion']);
        Route::post('Requisiciones/{requisicion}/aprobar',  [RequisicionCliController::class, 'approve'])
            ->name('Requisiciones.approve');
        Route::post('Requisiciones/{requisicion}/rechazar', [RequisicionCliController::class, 'reject'])
            ->name('Requisiciones.reject');

        Route::resource('TerRequisiciones', RequisicionTerController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['TerRequisiciones' => 'requisicion']);

        Route::resource('InventarioPertenencias', InventarioPertenenciasController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['InventarioPertenencias' => 'inventarioPertenencia']);
        Route::get('InventarioPertenencias/{inventarioPertenencia}/pdf', [InventarioPertenenciasController::class, 'pdf'])
            ->name('InventarioPertenencias.pdf');

        Route::post('Notificaciones/{notificacion}/leer', [CalendarioController::class, 'marcarLeida'])
            ->name('Notificaciones.leer');

        Route::get('NotificacionesIngreso/pendientes-jefe',      [NotificacionIngresoController::class, 'pendientesJefe'])
            ->name('NotificacionesIngreso.pendientesJefe');
        Route::get('NotificacionesIngreso/pendientes-consejero', [NotificacionIngresoController::class, 'pendientesConsejero'])
            ->name('NotificacionesIngreso.pendientesConsejero');
        Route::get('NotificacionesIngreso/consejeros',           [NotificacionIngresoController::class, 'consejeros'])
            ->name('NotificacionesIngreso.consejeros');
        Route::post('NotificacionesIngreso/{id}/asignar-consejero', [NotificacionIngresoController::class, 'asignarConsejero'])
            ->name('NotificacionesIngreso.asignarConsejero');
        Route::post('NotificacionesIngreso/{id}/marcar-leida',   [NotificacionIngresoController::class, 'marcarLeida'])
            ->name('NotificacionesIngreso.marcarLeida');

        Route::get('Agenda', [AgendaController::class, 'index'])->name('Agenda.index');

        // Incidencias del personal — solo para el Jefe Clínico (ver shared/JefeIncidenciaController)
        Route::resource('Incidencias', JefeIncidenciaController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->parameters(['Incidencias' => 'incidencia']);
        Route::post('Incidencias/{incidencia}/justificar', [JefeIncidenciaController::class, 'justificar'])
            ->name('Incidencias.justificar');

        Route::get('Calendario/eventos',    [CalendarioController::class, 'eventos'])->name('Calendario.eventos');
        Route::get('Calendario/pacientes',  [CalendarioController::class, 'pacientes'])->name('Calendario.pacientes');
        Route::get('Calendario/terapeutas', [CalendarioController::class, 'terapeutas'])->name('Calendario.terapeutas');
        Route::post('Calendario', [CalendarioController::class, 'store'])->name('Calendario.store');
        Route::post('Calendario/{actividad}/approve', [CalendarioController::class, 'approve'])->name('Calendario.approve');
        Route::post('Calendario/{actividad}/reject',  [CalendarioController::class, 'reject'])->name('Calendario.reject');
        Route::delete('Calendario/{actividad}', [CalendarioController::class, 'destroy'])->name('Calendario.destroy');
        Route::post('Calendario/{actividad}/solicitar-eliminacion', [CalendarioController::class, 'requestDelete'])->name('Calendario.requestDelete');
        Route::post('Calendario/{actividad}/approve-delete', [CalendarioController::class, 'approveDeleteRequest'])->name('Calendario.approveDelete');
        Route::post('Calendario/{actividad}/reject-delete',  [CalendarioController::class, 'rejectDeleteRequest'])->name('Calendario.rejectDelete');
    });
