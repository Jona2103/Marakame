<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class DirectorReadOnlyMiddleware
{
    private array $map = [
        // ADS
        'ADS.Pacientes.index'              => 'DIR.Pacientes.index',
        'ADS.Pacientes.show'               => 'DIR.Pacientes.show',
        'ADS.Admisiones.index'             => 'DIR.Admisiones.index',
        'ADS.Admisiones.show'              => 'DIR.Admisiones.show',
        'ADS.Requisiciones.index'          => 'DIR.RequisicionesADS.index',
        'ADS.Requisiciones.show'           => 'DIR.RequisicionesADS.show',
        // ADM - Finance
        'ADM.Recibos.index'                => 'DIR.Recibos.index',
        'ADM.Recibos.show'                 => 'DIR.Recibos.show',
        'ADM.FacturasGlobales.index'       => 'DIR.FacturasGlobales.index',
        'ADM.FacturasGlobales.show'        => 'DIR.FacturasGlobales.show',
        // ADM - Warehouse
        'ADM.OrdenesCompra.index'          => 'DIR.OrdenesCompra.index',
        'ADM.OrdenesCompra.show'           => 'DIR.OrdenesCompra.show',
        'ADM.Suministros.index'            => 'DIR.Suministros.index',
        'ADM.Proveedores.index'            => 'DIR.Proveedores.index',
        'ADM.Proveedores.show'             => 'DIR.Proveedores.show',
        'ADM.RecepcionesAlmacen.index'     => 'DIR.RecepcionesAlmacen.index',
        'ADM.RecepcionesAlmacen.show'      => 'DIR.RecepcionesAlmacen.show',
        'ADM.Inventario.index'             => 'DIR.Inventario.index',
        'ADM.Inventario.show'              => 'DIR.Inventario.show',
        'ADM.TransferenciasProducto.index' => 'DIR.TransferenciasProducto.index',
        'ADM.TransferenciasProducto.show'  => 'DIR.TransferenciasProducto.show',
        // ADM - Treasury
        'ADM.TransferenciasBancarias.index' => 'DIR.TransferenciasBancarias.index',
        'ADM.TransferenciasBancarias.show'  => 'DIR.TransferenciasBancarias.show',
        // ADM - HR
        'ADM.Personal.index'               => 'DIR.Personal.index',
        'ADM.Personal.show'                => 'DIR.Personal.show',
        'ADM.Nomina.index'                 => 'DIR.Nomina.index',
        'ADM.Nomina.show'                  => 'DIR.Nomina.show',
        'ADM.Incidencias.index'            => 'DIR.IncidenciasADM.index',
        'ADM.Incidencias.show'             => 'DIR.IncidenciasADM.show',
        'ADM.Permisos.index'               => 'DIR.Permisos.index',
        'ADM.Permisos.show'                => 'DIR.Permisos.show',
        // CLI
        'CLI.Sesiones.index'               => 'DIR.Sesiones.index',
        'CLI.Sesiones.show'                => 'DIR.Sesiones.show',
        'CLI.Planes.index'                 => 'DIR.Planes.index',
        'CLI.Planes.show'                  => 'DIR.Planes.show',
        'CLI.Notas.index'                  => 'DIR.Notas.index',
        'CLI.Notas.show'                   => 'DIR.Notas.show',
        'CLI.InventarioPertenencias.index' => 'DIR.InventarioPertenencias.index',
        'CLI.InventarioPertenencias.show'  => 'DIR.InventarioPertenencias.show',
        'CLI.Expedientes.index'            => 'DIR.Expedientes.index',
        'CLI.Expedientes.show'             => 'DIR.Expedientes.show',
        // MED
        'MED.SignosVitales.index'          => 'DIR.SignosVitales.index',
        'MED.SignosVitales.show'           => 'DIR.SignosVitales.show',
        'MED.ValoracionMedica.index'       => 'DIR.ValoracionMedica.index',
        'MED.ValoracionMedica.show'        => 'DIR.ValoracionMedica.show',
        'MED.HistoriaClinica.index'        => 'DIR.HistoriaClinica.index',
        'MED.HistoriaClinica.show'         => 'DIR.HistoriaClinica.show',
        'MED.NotaEvolucion.index'          => 'DIR.NotaEvolucion.index',
        'MED.NotaEvolucion.show'           => 'DIR.NotaEvolucion.show',
        'MED.InventarioMedico.index'       => 'DIR.InventarioMedico.index',
        'MED.InventarioMedico.show'        => 'DIR.InventarioMedico.show',
        'MED.MedicamentoControlado.index'  => 'DIR.MedicamentoControlado.index',
        'MED.MedicamentoControlado.show'   => 'DIR.MedicamentoControlado.show',
        'MED.ReferenciaMedica.index'       => 'DIR.ReferenciaMedica.index',
        'MED.ReferenciaMedica.show'        => 'DIR.ReferenciaMedica.show',
        'MED.AtencionPersonal.index'       => 'DIR.AtencionPersonal.index',
        'MED.AtencionPersonal.show'        => 'DIR.AtencionPersonal.show',
        'MED.Detox.index'                  => 'DIR.Detox.index',
        'MED.Detox.show'                   => 'DIR.Detox.show',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (!$request->isMethod('GET') || !auth()->check()) {
            return $next($request);
        }

        $rol = auth()->user()->personal?->rol_clave ?? auth()->user()->role ?? '';
        if ($rol !== 'director') {
            return $next($request);
        }

        $routeName = Route::currentRouteName();
        if ($routeName && isset($this->map[$routeName])) {
            $params = $request->route()->parameters();
            return redirect()->route($this->map[$routeName], $params);
        }

        return $next($request);
    }
}
