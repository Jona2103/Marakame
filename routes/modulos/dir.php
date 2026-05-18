<?php

use App\Http\Controllers\Modulos\DIR\AuditLogController;
use App\Http\Controllers\Modulos\DIR\DashboardController;
use App\Http\Controllers\Modulos\DIR\UsuarioController;
// ADS
use App\Http\Controllers\Modulos\DIR\ADS\PacienteDirController;
use App\Http\Controllers\Modulos\DIR\ADS\AdmisionDirController;
use App\Http\Controllers\Modulos\DIR\ADS\RequisicionADSDirController;
// CLI
use App\Http\Controllers\Modulos\DIR\CLI\SesionDirController;
use App\Http\Controllers\Modulos\DIR\CLI\PlanDirController;
use App\Http\Controllers\Modulos\DIR\CLI\NotaDirController;
use App\Http\Controllers\Modulos\DIR\CLI\InventarioPertenenciasDirController;
use App\Http\Controllers\Modulos\DIR\CLI\ExpedienteDirController;
// MED
use App\Http\Controllers\Modulos\DIR\MED\SignosVitalesDirController;
use App\Http\Controllers\Modulos\DIR\MED\ValoracionMedicaDirController;
use App\Http\Controllers\Modulos\DIR\MED\HistoriaClinicaDirController;
use App\Http\Controllers\Modulos\DIR\MED\NotaEvolucionDirController;
use App\Http\Controllers\Modulos\DIR\MED\InventarioMedicoDirController;
use App\Http\Controllers\Modulos\DIR\MED\MedicamentoControladoDirController;
use App\Http\Controllers\Modulos\DIR\MED\ReferenciaMedicaDirController;
use App\Http\Controllers\Modulos\DIR\MED\AtencionPersonalDirController;
use App\Http\Controllers\Modulos\DIR\MED\DetoxDirController;
// ADM
use App\Http\Controllers\Modulos\DIR\ADM\ReciboDirController;
use App\Http\Controllers\Modulos\DIR\ADM\FacturaGlobalDirController;
use App\Http\Controllers\Modulos\DIR\ADM\OrdenCompraDirController;
use App\Http\Controllers\Modulos\DIR\ADM\NominaDirController;
use App\Http\Controllers\Modulos\DIR\ADM\TransferenciaBancariaDirController;
use App\Http\Controllers\Modulos\DIR\ADM\RecepcionAlmacenDirController;
use App\Http\Controllers\Modulos\DIR\ADM\InventarioDirController;
use App\Http\Controllers\Modulos\DIR\ADM\PersonalDirController;
use App\Http\Controllers\Modulos\DIR\ADM\ProveedorDirController;
use App\Http\Controllers\Modulos\DIR\ADM\SuministroDirController;
use App\Http\Controllers\Modulos\DIR\ADM\IncidenciaADMDirController;
use App\Http\Controllers\Modulos\DIR\ADM\PermisoDirController;
use App\Http\Controllers\Modulos\DIR\ADM\TransferenciaProductoDirController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:management,read'])
    ->prefix('DIR')
    ->name('DIR.')
    ->group(function () {

        // ── Dirección General (existentes) ──────────────────────────
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('Usuarios', UsuarioController::class)->only(['index', 'show']);
        Route::resource('Usuarios', UsuarioController::class)
            ->except(['index', 'show'])
            ->middleware('role:director_admin,admin');
        Route::get('/logs', [AuditLogController::class, 'index'])->name('logs.index');

        // ── ADS — Solo lectura ──────────────────────────────────────
        Route::get('Pacientes', [PacienteDirController::class, 'index'])->name('Pacientes.index');
        Route::get('Pacientes/{paciente}', [PacienteDirController::class, 'show'])->name('Pacientes.show');

        Route::get('Admisiones', [AdmisionDirController::class, 'index'])->name('Admisiones.index');
        Route::get('Admisiones/{id}', [AdmisionDirController::class, 'show'])
            ->name('Admisiones.show')
            ->where('id', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}');

        Route::get('RequisicionesADS', [RequisicionADSDirController::class, 'index'])->name('RequisicionesADS.index');
        Route::get('RequisicionesADS/{requisicion}', [RequisicionADSDirController::class, 'show'])->name('RequisicionesADS.show');

        // ── CLI — Solo lectura ──────────────────────────────────────
        Route::get('Sesiones', [SesionDirController::class, 'index'])->name('Sesiones.index');
        Route::get('Sesiones/{sesion}', [SesionDirController::class, 'show'])->name('Sesiones.show');

        Route::get('Planes', [PlanDirController::class, 'index'])->name('Planes.index');
        Route::get('Planes/{plane}', [PlanDirController::class, 'show'])->name('Planes.show');

        Route::get('Notas', [NotaDirController::class, 'index'])->name('Notas.index');
        Route::get('Notas/{nota}', [NotaDirController::class, 'show'])->name('Notas.show');

        Route::get('InventarioPertenencias', [InventarioPertenenciasDirController::class, 'index'])->name('InventarioPertenencias.index');
        Route::get('InventarioPertenencias/{inventarioPertenencia}', [InventarioPertenenciasDirController::class, 'show'])->name('InventarioPertenencias.show');

        Route::get('Expedientes', [ExpedienteDirController::class, 'index'])->name('Expedientes.index');
        Route::get('Expedientes/{uuid}', [ExpedienteDirController::class, 'show'])->name('Expedientes.show');

        // ── MED — Solo lectura ──────────────────────────────────────
        Route::get('SignosVitales', [SignosVitalesDirController::class, 'index'])->name('SignosVitales.index');
        Route::get('SignosVitales/{vitalSign}', [SignosVitalesDirController::class, 'show'])->name('SignosVitales.show');

        Route::get('ValoracionMedica', [ValoracionMedicaDirController::class, 'index'])->name('ValoracionMedica.index');
        Route::get('ValoracionMedica/{valoracion_medica}', [ValoracionMedicaDirController::class, 'show'])->name('ValoracionMedica.show');

        Route::get('HistoriaClinica', [HistoriaClinicaDirController::class, 'index'])->name('HistoriaClinica.index');
        Route::get('HistoriaClinica/{historia_clinica}', [HistoriaClinicaDirController::class, 'show'])->name('HistoriaClinica.show');

        Route::get('NotaEvolucion', [NotaEvolucionDirController::class, 'index'])->name('NotaEvolucion.index');
        Route::get('NotaEvolucion/{nota}', [NotaEvolucionDirController::class, 'show'])->name('NotaEvolucion.show');

        Route::get('InventarioMedico', [InventarioMedicoDirController::class, 'index'])->name('InventarioMedico.index');
        Route::get('InventarioMedico/{InventarioMedico}', [InventarioMedicoDirController::class, 'show'])->name('InventarioMedico.show');

        Route::get('MedicamentoControlado', [MedicamentoControladoDirController::class, 'index'])->name('MedicamentoControlado.index');
        Route::get('MedicamentoControlado/{medicamentoControlado}', [MedicamentoControladoDirController::class, 'show'])->name('MedicamentoControlado.show');

        Route::get('ReferenciaMedica', [ReferenciaMedicaDirController::class, 'index'])->name('ReferenciaMedica.index');
        Route::get('ReferenciaMedica/{referenciaMedica}', [ReferenciaMedicaDirController::class, 'show'])->name('ReferenciaMedica.show');

        Route::get('AtencionPersonal', [AtencionPersonalDirController::class, 'index'])->name('AtencionPersonal.index');
        Route::get('AtencionPersonal/{atencionPersonal}', [AtencionPersonalDirController::class, 'show'])->name('AtencionPersonal.show');

        Route::get('Detox', [DetoxDirController::class, 'index'])->name('Detox.index');
        Route::get('Detox/{detox}', [DetoxDirController::class, 'show'])->name('Detox.show');

        // ── ADM — Solo lectura ──────────────────────────────────────
        Route::get('Recibos', [ReciboDirController::class, 'index'])->name('Recibos.index');
        Route::get('Recibos/{recibo}', [ReciboDirController::class, 'show'])->name('Recibos.show');

        Route::get('FacturasGlobales', [FacturaGlobalDirController::class, 'index'])->name('FacturasGlobales.index');
        Route::get('FacturasGlobales/{facturaGlobal}', [FacturaGlobalDirController::class, 'show'])->name('FacturasGlobales.show');

        Route::get('OrdenesCompra', [OrdenCompraDirController::class, 'index'])->name('OrdenesCompra.index');
        Route::get('OrdenesCompra/{ordenCompra}', [OrdenCompraDirController::class, 'show'])->name('OrdenesCompra.show');

        Route::get('Nomina', [NominaDirController::class, 'index'])->name('Nomina.index');
        Route::get('Nomina/{nomina}', [NominaDirController::class, 'show'])->name('Nomina.show');

        Route::get('TransferenciasBancarias', [TransferenciaBancariaDirController::class, 'index'])->name('TransferenciasBancarias.index');
        Route::get('TransferenciasBancarias/{transferenciaBancaria}', [TransferenciaBancariaDirController::class, 'show'])->name('TransferenciasBancarias.show');

        Route::get('RecepcionesAlmacen', [RecepcionAlmacenDirController::class, 'index'])->name('RecepcionesAlmacen.index');
        Route::get('RecepcionesAlmacen/{recepcionAlmacen}', [RecepcionAlmacenDirController::class, 'show'])->name('RecepcionesAlmacen.show');

        Route::get('Inventario', [InventarioDirController::class, 'index'])->name('Inventario.index');
        Route::get('Inventario/{inventario}', [InventarioDirController::class, 'show'])->name('Inventario.show');

        Route::get('Personal', [PersonalDirController::class, 'index'])->name('Personal.index');
        Route::get('Personal/{personal}', [PersonalDirController::class, 'show'])->name('Personal.show');

        Route::get('Proveedores', [ProveedorDirController::class, 'index'])->name('Proveedores.index');
        Route::get('Proveedores/{proveedor}', [ProveedorDirController::class, 'show'])->name('Proveedores.show');

        Route::get('Suministros', [SuministroDirController::class, 'index'])->name('Suministros.index');

        Route::get('IncidenciasADM', [IncidenciaADMDirController::class, 'index'])->name('IncidenciasADM.index');
        Route::get('IncidenciasADM/{incidencia}', [IncidenciaADMDirController::class, 'show'])->name('IncidenciasADM.show');

        Route::get('Permisos', [PermisoDirController::class, 'index'])->name('Permisos.index');
        Route::get('Permisos/{permiso}', [PermisoDirController::class, 'show'])->name('Permisos.show');

        Route::get('TransferenciasProducto', [TransferenciaProductoDirController::class, 'index'])->name('TransferenciasProducto.index');
        Route::get('TransferenciasProducto/{transferenciaProducto}', [TransferenciaProductoDirController::class, 'show'])->name('TransferenciasProducto.show');
    });
