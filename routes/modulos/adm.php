<?php

use App\Http\Controllers\Modulos\ADM\ConciliacionController;
use App\Http\Controllers\Modulos\ADM\FacturaGlobalController;
use App\Http\Controllers\Modulos\ADM\IncidenciaController;
use App\Http\Controllers\Modulos\ADM\SuministroController;
use App\Http\Controllers\Modulos\ADM\InventarioController;
use App\Http\Controllers\Modulos\ADM\NominaController;
use App\Http\Controllers\Modulos\ADM\OrdenCompraController;
use App\Http\Controllers\Modulos\ADM\PermisoController;
use App\Http\Controllers\Modulos\ADM\PersonalController;
use App\Http\Controllers\Modulos\ADM\ProveedorController;
use App\Http\Controllers\Modulos\ADM\ReciboController;
use App\Http\Controllers\Modulos\ADM\RecepcionAlmacenController;
use App\Http\Controllers\Modulos\ADM\RequisicionController;
use App\Http\Controllers\Modulos\ADM\TransferenciaBancariaController;
use App\Http\Controllers\Modulos\ADM\TransferenciaProductoController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])
    ->prefix('ADM')
    ->name('ADM.')
    ->group(function () {

        Route::get('/', [ModuleDashboardController::class, 'adm'])->name('dashboard');

        // ── Recursos Financieros ───────────────────────────────────
        Route::middleware('permission:finance,read')->group(function () {
            Route::resource('Recibos', ReciboController::class)
                ->parameters(['Recibos' => 'recibo']);
            Route::post('Recibos/{recibo}/verificar', [ReciboController::class, 'verify'])
                ->name('Recibos.verify');
            Route::get('Recibos/socioeconomico/{patient}', [ReciboController::class, 'datosSocioeconomico'])
                ->name('Recibos.socioeconomico');

            Route::resource('FacturasGlobales', FacturaGlobalController::class)
                ->except(['edit', 'update'])
                ->parameters(['FacturasGlobales' => 'facturaGlobal']);

            Route::get('Conciliacion', [ConciliacionController::class, 'index'])
                ->name('Conciliacion.index');
            Route::post('Conciliacion/movimiento', [ConciliacionController::class, 'storeMovimiento'])
                ->name('Conciliacion.storeMovimiento');
            Route::post('Conciliacion/movimiento/{movimiento}/conciliar', [ConciliacionController::class, 'match'])
                ->name('Conciliacion.match');
            Route::patch('Conciliacion/movimiento/{movimiento}/desconciliar', [ConciliacionController::class, 'unmatch'])
                ->name('Conciliacion.unmatch');
            Route::delete('Conciliacion/movimiento/{movimiento}', [ConciliacionController::class, 'destroyMovimiento'])
                ->name('Conciliacion.destroyMovimiento');
        });

        // ── Recursos Materiales (compras + almacén) ────────────────
        Route::middleware('permission:warehouse,read')->group(function () {
            Route::resource('Requisiciones', RequisicionController::class)
                ->except(['edit', 'update'])
                ->parameters(['Requisiciones' => 'requisicion']);
            Route::post('Requisiciones/{requisicion}/aprobar/{nivel}', [RequisicionController::class, 'approve'])
                ->name('Requisiciones.approve');
            Route::post('Requisiciones/{requisicion}/rechazar', [RequisicionController::class, 'reject'])
                ->name('Requisiciones.reject');
            Route::get('Requisiciones/{requisicion}/imprimir', [RequisicionController::class, 'print'])
                ->name('Requisiciones.print');

            Route::resource('OrdenesCompra', OrdenCompraController::class)
                ->except(['edit', 'update'])
                ->parameters(['OrdenesCompra' => 'ordenCompra']);
            Route::post('OrdenesCompra/{ordenCompra}/cotizacion', [OrdenCompraController::class, 'storeCotizacion'])
                ->name('OrdenesCompra.cotizacion.store');
            Route::post('OrdenesCompra/{ordenCompra}/autorizar', [OrdenCompraController::class, 'authorize'])
                ->name('OrdenesCompra.authorize');

            Route::resource('Suministros', SuministroController::class)
                ->parameters(['Suministros' => 'suministro']);
            Route::patch('Suministros/{suministro}/toggle', [SuministroController::class, 'toggleActivo'])
                ->name('Suministros.toggleActivo');
            Route::patch('Suministros/{suministro}/precio', [SuministroController::class, 'updatePrecio'])
                ->name('Suministros.updatePrecio');

            Route::resource('Proveedores', ProveedorController::class)
                ->parameters(['Proveedores' => 'proveedor']);
            Route::post('Proveedores/{proveedor}/suministros', [ProveedorController::class, 'syncSuministros'])
                ->name('Proveedores.syncSuministros');

            Route::resource('RecepcionesAlmacen', RecepcionAlmacenController::class)
                ->except(['edit', 'update', 'destroy'])
                ->parameters(['RecepcionesAlmacen' => 'recepcionAlmacen']);
            Route::post('RecepcionesAlmacen/{recepcionAlmacen}/aceptar', [RecepcionAlmacenController::class, 'accept'])
                ->name('RecepcionesAlmacen.accept');
            Route::post('RecepcionesAlmacen/{recepcionAlmacen}/rechazar', [RecepcionAlmacenController::class, 'reject'])
                ->name('RecepcionesAlmacen.reject');
            Route::post('RecepcionesAlmacen/{recepcionAlmacen}/devolver', [RecepcionAlmacenController::class, 'devolver'])
                ->name('RecepcionesAlmacen.devolver');

            Route::resource('Inventario', InventarioController::class)
                ->parameters(['Inventario' => 'inventario']);
            Route::post('Inventario/{inventario}/movimiento', [InventarioController::class, 'storeMovimiento'])
                ->name('Inventario.movimiento.store');

            Route::resource('TransferenciasProducto', TransferenciaProductoController::class)
                ->except(['edit', 'update', 'destroy'])
                ->parameters(['TransferenciasProducto' => 'transferenciaProducto']);
            Route::post('TransferenciasProducto/{transferenciaProducto}/completar', [TransferenciaProductoController::class, 'complete'])
                ->name('TransferenciasProducto.complete');
            Route::post('TransferenciasProducto/{transferenciaProducto}/rechazar', [TransferenciaProductoController::class, 'reject'])
                ->name('TransferenciasProducto.reject');
        });

        // ── Tesorería ──────────────────────────────────────────────
        Route::middleware('permission:treasury,read')->group(function () {
            Route::resource('TransferenciasBancarias', TransferenciaBancariaController::class)
                ->except(['edit', 'update'])
                ->parameters(['TransferenciasBancarias' => 'transferenciaBancaria']);
            Route::post('TransferenciasBancarias/{transferenciaBancaria}/validar', [TransferenciaBancariaController::class, 'validate'])
                ->name('TransferenciasBancarias.validate');
            Route::post('TransferenciasBancarias/{transferenciaBancaria}/autorizar', [TransferenciaBancariaController::class, 'authorize'])
                ->name('TransferenciasBancarias.authorize');
            Route::post('TransferenciasBancarias/{transferenciaBancaria}/ejecutar', [TransferenciaBancariaController::class, 'execute'])
                ->name('TransferenciasBancarias.execute');
        });

        // ── Recursos Humanos ───────────────────────────────────────
        Route::middleware('permission:hr,read')->group(function () {
            Route::resource('Personal', PersonalController::class)
                ->parameters(['Personal' => 'personal'])
                ->except(['destroy']);
            Route::post('Personal/{personal}/baja', [PersonalController::class, 'baja'])
                ->name('Personal.baja');

            Route::resource('Nomina', NominaController::class)
                ->except(['edit', 'update'])
                ->parameters(['Nomina' => 'nomina']);
            Route::post('Nomina/{nomina}/validar-horas', [NominaController::class, 'validateHours'])
                ->name('Nomina.validateHours');
            Route::post('Nomina/{nomina}/solicitar-subsidio', [NominaController::class, 'requestSubsidy'])
                ->name('Nomina.requestSubsidy');
            Route::post('Nomina/{nomina}/confirmar-subsidio', [NominaController::class, 'confirmSubsidy'])
                ->name('Nomina.confirmSubsidy');
            Route::post('Nomina/{nomina}/autorizar-pago', [NominaController::class, 'authorizePayment'])
                ->name('Nomina.authorizePayment');
            Route::post('Nomina/{nomina}/firmar', [NominaController::class, 'sign'])
                ->name('Nomina.sign');

            Route::resource('Incidencias', IncidenciaController::class)
                ->parameters(['Incidencias' => 'incidencia'])
                ->only(['index', 'create', 'store', 'show', 'destroy']);
            Route::post('Incidencias/{incidencia}/justificar', [IncidenciaController::class, 'justificar'])
                ->name('Incidencias.justificar');

            Route::resource('Permisos', PermisoController::class)
                ->parameters(['Permisos' => 'permiso'])
                ->only(['index', 'create', 'store', 'show']);
            Route::post('Permisos/{permiso}/aprobar', [PermisoController::class, 'aprobar'])
                ->name('Permisos.aprobar');
            Route::post('Permisos/{permiso}/rechazar', [PermisoController::class, 'rechazar'])
                ->name('Permisos.rechazar');
        });

        // ── Suministros: registro rápido (compartido entre MED, CLI, ADS) ──
        Route::post('Suministros/quick-store', [SuministroController::class, 'quickStore'])
            ->name('Suministros.quickStore');
    });
