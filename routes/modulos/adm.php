<?php

use App\Http\Controllers\Modulos\ADM\AdminPartidasController;
use App\Http\Controllers\Modulos\ADM\SolicitudPasoController;
use App\Http\Controllers\Modulos\ADM\AutorizarCompraController;
use App\Http\Controllers\Modulos\ADM\AvancePoaController;
use App\Http\Controllers\Modulos\ADM\BitacoraComprasController;
use App\Http\Controllers\Modulos\ADM\ConciliacionController;
use App\Http\Controllers\Modulos\ADM\CuadreIngresosController;
use App\Http\Controllers\Modulos\ADM\ExportacionDatosContablesController;
use App\Http\Controllers\Modulos\ADM\FacturaProveedorController;
use App\Http\Controllers\Modulos\ADM\FinancieroJuridicoController;
use App\Http\Controllers\Modulos\ADM\PagareController;
use App\Http\Controllers\Modulos\ADM\PagosProveedoresController;
use App\Http\Controllers\Modulos\ADM\ReporteComprasController;
use App\Http\Controllers\Modulos\ADM\ValidacionCfdiController;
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

            // ── Cuadre de Ingresos ────────────────────────────────
            Route::get('CuadreIngresos', [CuadreIngresosController::class, 'index'])->name('CuadreIngresos.index');
            Route::get('CuadreIngresos/pdf', [CuadreIngresosController::class, 'pdf'])->name('CuadreIngresos.pdf');
            Route::get('CuadreIngresos/excel', [CuadreIngresosController::class, 'excel'])->name('CuadreIngresos.excel');
            Route::get('CuadreIngresos/ingreso-propio', [CuadreIngresosController::class, 'ingresoPropio'])->name('CuadreIngresos.ingresoPropio');
            Route::post('CuadreIngresos/ingreso-propio', [CuadreIngresosController::class, 'storeIngreso'])->name('CuadreIngresos.storeIngreso');

            // ── Pagarés ───────────────────────────────────────────
            Route::get('Pagares', [PagareController::class, 'index'])->name('Pagares.index');
            Route::get('Pagares/crear', [PagareController::class, 'create'])->name('Pagares.create');
            Route::post('Pagares', [PagareController::class, 'store'])->name('Pagares.store');
            Route::get('Pagares/buscar-paciente', [PagareController::class, 'buscarPaciente'])->name('Pagares.buscarPaciente');
            Route::get('Pagares/vista-previa', [PagareController::class, 'vistaPrevia'])->name('Pagares.vistaPrevia');
            Route::get('Pagares/{id}/pdf', [PagareController::class, 'pdf'])->name('Pagares.pdf');
        });

        // ── Recursos Materiales (compras + almacén) ────────────────
        Route::middleware('permission:warehouse,read')->group(function () {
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

            // ── Solicitudes de Paso (CU-26) ──────────────────────
            Route::resource('SolicitudesPaso', SolicitudPasoController::class)
                ->only(['index', 'create', 'store', 'show'])
                ->parameters(['SolicitudesPaso' => 'solicitudesPaso']);
            Route::post('SolicitudesPaso/{solicitudesPaso}/firmar', [SolicitudPasoController::class, 'firmar'])
                ->name('SolicitudesPaso.firmar');
            Route::post('SolicitudesPaso/{solicitudesPaso}/autorizar', [SolicitudPasoController::class, 'autorizar'])
                ->name('SolicitudesPaso.autorizar');
            Route::post('SolicitudesPaso/{solicitudesPaso}/rechazar', [SolicitudPasoController::class, 'rechazar'])
                ->name('SolicitudesPaso.rechazar');

            // ── Bitácora y reportes de compras ────────────────────
            Route::get('BitacoraCompras', [BitacoraComprasController::class, 'index'])->name('BitacoraCompras.index');
            Route::get('BitacoraCompras/pdf', [BitacoraComprasController::class, 'pdf'])->name('BitacoraCompras.pdf');

            Route::get('ReporteCompras', [ReporteComprasController::class, 'index'])->name('ReporteCompras.index');
            Route::get('ReporteCompras/pdf', [ReporteComprasController::class, 'pdf'])->name('ReporteCompras.pdf');
            Route::get('ReporteCompras/excel', [ReporteComprasController::class, 'excel'])->name('ReporteCompras.excel');

            Route::get('ValidacionCfdi', [ValidacionCfdiController::class, 'index'])->name('ValidacionCfdi.index');
            Route::patch('ValidacionCfdi/{cfdiId}/validar', [ValidacionCfdiController::class, 'validar'])->name('ValidacionCfdi.validar');
            Route::patch('ValidacionCfdi/{cfdiId}/rechazar', [ValidacionCfdiController::class, 'rechazar'])->name('ValidacionCfdi.rechazar');
            Route::get('ValidacionCfdi/{cfdiId}/archivo/{tipo}', [ValidacionCfdiController::class, 'archivo'])->name('ValidacionCfdi.archivo');

            Route::get('AutorizarCompra', [AutorizarCompraController::class, 'index'])->name('AutorizarCompra.index');
            Route::patch('AutorizarCompra/{ordenCompra}/autorizar', [AutorizarCompraController::class, 'autorizar'])->name('AutorizarCompra.autorizar');
            Route::patch('AutorizarCompra/{ordenCompra}/rechazar', [AutorizarCompraController::class, 'rechazar'])->name('AutorizarCompra.rechazar');

            Route::get('AdminPartidas', [AdminPartidasController::class, 'index'])->name('AdminPartidas.index');
            Route::post('AdminPartidas', [AdminPartidasController::class, 'store'])->name('AdminPartidas.store');
            Route::patch('AdminPartidas/{id}', [AdminPartidasController::class, 'update'])->name('AdminPartidas.update');
            Route::delete('AdminPartidas/{id}', [AdminPartidasController::class, 'destroy'])->name('AdminPartidas.destroy');

            Route::get('PagosProveedores', [PagosProveedoresController::class, 'index'])->name('PagosProveedores.index');
            Route::get('PagosProveedores/{cfdiId}/registrar', [PagosProveedoresController::class, 'registrar'])->name('PagosProveedores.registrar');
            Route::post('PagosProveedores/{cfdiId}', [PagosProveedoresController::class, 'store'])->name('PagosProveedores.store');

            // ── Exportación de Datos Contables (Proc. 3: Transferencias) ────────
            Route::get('ExportacionDatosContables', [ExportacionDatosContablesController::class, 'index'])->name('ExportacionDatosContables.index');
            Route::get('ExportacionDatosContables/{id}', [ExportacionDatosContablesController::class, 'show'])->name('ExportacionDatosContables.show');

            // ── Factura Proveedor ─────────────────────────────────────────────
            Route::get('FacturaProveedor', [FacturaProveedorController::class, 'formulario'])->name('FacturaProveedor.formulario');
            Route::get('FacturaProveedor/buscar-orden', [FacturaProveedorController::class, 'buscarOrden'])->name('FacturaProveedor.buscarOrden');
            Route::post('FacturaProveedor', [FacturaProveedorController::class, 'store'])->name('FacturaProveedor.store');
        });

        // ── POA (acceso management) ────────────────────────────────
        Route::middleware('permission:management,read')->group(function () {
            Route::get('AvancePOA', [AvancePoaController::class, 'index'])->name('AvancePOA.index');
            Route::patch('AvancePOA/presupuesto', [AvancePoaController::class, 'actualizarPresupuesto'])->name('AvancePOA.presupuesto');
            Route::get('AvancePOA/pdf', [AvancePoaController::class, 'pdf'])->name('AvancePOA.pdf');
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

        // ── Financiero y Jurídico ──────────────────────────────────────────────
        Route::middleware('permission:finance,read')->group(function () {
            Route::get('FinancieroJuridico/ConsultaPagareEgreso', [FinancieroJuridicoController::class, 'consultaPagareEgreso'])
                ->name('FinancieroJuridico.consultaPagareEgreso');
            Route::get('FinancieroJuridico/ConsultaPagareEgreso/buscar-paciente', [FinancieroJuridicoController::class, 'buscarPaciente'])
                ->name('FinancieroJuridico.buscarPaciente');
            Route::get('FinancieroJuridico/ConsultaPagareEgreso/buscar-pagare', [FinancieroJuridicoController::class, 'buscarPagare'])
                ->name('FinancieroJuridico.buscarPagare');
            Route::post('FinancieroJuridico/ConsultaPagareEgreso/{pagareId}/abono', [FinancieroJuridicoController::class, 'storeAbono'])
                ->name('FinancieroJuridico.storeAbono');

            Route::get('FinancieroJuridico/ControlarPagosAdeudos', [FinancieroJuridicoController::class, 'controlarPagosAdeudos'])
                ->name('FinancieroJuridico.controlarPagosAdeudos');

            Route::get('FinancieroJuridico/RegistrarConvenioCostos', [FinancieroJuridicoController::class, 'registrarConvenioCostos'])
                ->name('FinancieroJuridico.registrarConvenioCostos');
            Route::get('FinancieroJuridico/RegistrarConvenioCostos/buscar-convenio', [FinancieroJuridicoController::class, 'buscarConvenio'])
                ->name('FinancieroJuridico.buscarConvenio');
            Route::post('FinancieroJuridico/RegistrarConvenioCostos/registrar', [FinancieroJuridicoController::class, 'storeConvenio'])
                ->name('FinancieroJuridico.registrarConvenio');
        });

        // ── Suministros: registro rápido (compartido entre MED, CLI, ADS) ──
        Route::post('Suministros/quick-store', [SuministroController::class, 'quickStore'])
            ->name('Suministros.quickStore');
    });
