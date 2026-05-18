<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use App\Models\ArticuloOrdenCompra;
use App\Models\Cotizacion;
use App\Models\Proveedor;
use App\Models\Requisicion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrdenCompraController extends Controller
{
    public function index(Request $request)
    {
        $query = OrdenCompra::with('requisicion', 'creadoPor');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $ordenes = $query->orderByDesc('fecha_orden')->paginate(15);

        return view('modulos.adm.ordenes_compra.index', compact('ordenes'));
    }

    public function create()
    {
        $requisiciones = Requisicion::aprobada()
            ->with(['articulos.suministro.proveedores'])
            ->orderByDesc('id')
            ->get();
        $proveedores   = Proveedor::where('activo', true)
            ->with('suministros')
            ->orderBy('nombre')
            ->get();

        // Catálogo completo de suministros para búsqueda por id Y por nombre (cuando suministro_id es null)
        $suministrosCatalogo = \App\Models\Suministro::activos()
            ->get(['id', 'nombre', 'precio_referencia'])
            ->map(fn($s) => [
                'id'     => $s->id,
                'nombre' => $s->nombre,
                'precio' => (float) ($s->precio_referencia ?? 0),
            ])
            ->values()
            ->toArray();

        // Datos de proveedores para la UI dinámica (evita @json() multilínea en Blade)
        $proveedoresJs = $proveedores->map(fn($p) => [
            'id'               => $p->id,
            'nombre'           => $p->nombre,
            'nombre_comercial' => $p->nombre_comercial ?? '',
            'rfc'              => $p->rfc ?? '',
            'precios'          => $p->suministros->pluck('pivot.precio', 'id')->toArray(),
        ])->values()->toArray();

        return view('modulos.adm.ordenes_compra.create', compact('requisiciones', 'proveedores', 'suministrosCatalogo', 'proveedoresJs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requisicion_id'           => 'required|exists:requisiciones,id',
            'es_compra_mayor'          => 'boolean',
            'justificacion'            => 'required|string',
            'proveedores'              => 'required|array|min:1',
            'proveedores.*.nombre'     => 'required|string|max:255',
            'proveedores.*.rfc'        => 'nullable|string|max:13',
            'proveedores.*.id'         => 'nullable|exists:proveedores,id',
            'articulos'                           => 'required|array|min:1',
            'articulos.*.nombre'                  => 'nullable|string|max:255',
            'articulos.*.descripcion'             => 'required|string|max:255',
            'articulos.*.unidad'                  => 'required|string|max:50',
            'articulos.*.cantidad'                => 'required|integer|min:1',
            'articulos.*.precio'                  => 'required|numeric|min:0',
            'articulos.*.articulo_requisicion_id' => 'nullable|exists:articulos_requisicion,id',
            'articulos.*.proveedor_id'            => 'nullable|exists:proveedores,id',
            'articulos.*.proveedor_nombre'        => 'nullable|string|max:255',
            'articulos.*.proveedor_rfc'           => 'nullable|string|max:13',
        ]);

        $requisicion = Requisicion::findOrFail($validated['requisicion_id']);
        if ($requisicion->estatus !== 'aprobada') {
            return back()->with('error', 'La requisición no está aprobada.');
        }

        $anio = now()->year;
        $last = OrdenCompra::where('folio_orden', 'like', "OC-{$anio}-%")
            ->orderByDesc('folio_orden')->value('folio_orden');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('OC-%d-%04d', $anio, $num);

        $esMayor = $request->boolean('es_compra_mayor');

        $todasProvs  = array_values($validated['proveedores']);
        $primaryProv = $todasProvs[0];
        $extraProvs  = count($todasProvs) > 1 ? array_slice($todasProvs, 1) : null;

        $orden = OrdenCompra::create([
            'folio_orden'       => $folio,
            'requisicion_id'    => $validated['requisicion_id'],
            'proveedor_id'      => $primaryProv['id'] ?? null,
            'proveedor_nombre'  => $primaryProv['nombre'],
            'proveedor_rfc'     => $primaryProv['rfc'] ?? null,
            'proveedores_extra' => $extraProvs,
            'fecha_orden'       => now()->toDateString(),
            'es_compra_mayor'   => $esMayor,
            'justificacion'     => $validated['justificacion'],
            'estatus'           => $esMayor ? 'pendiente_cotizaciones' : 'cotizada',
            'creado_por'        => $request->user()->id_usuario,
        ]);

        $total = 0;
        foreach ($validated['articulos'] as $art) {
            $subtotal = (float) $art['cantidad'] * (float) $art['precio'];
            ArticuloOrdenCompra::create([
                'orden_compra_id'         => $orden->id,
                'articulo_requisicion_id' => $art['articulo_requisicion_id'] ?? null,
                'proveedor_id'            => $art['proveedor_id'] ?? null,
                'proveedor_nombre'        => $art['proveedor_nombre'] ?? null,
                'proveedor_rfc'           => $art['proveedor_rfc'] ?? null,
                'nombre'                  => $art['nombre'] ?? null,
                'descripcion'             => $art['descripcion'],
                'unidad'                  => $art['unidad'],
                'cantidad'                => (int) $art['cantidad'],
                'precio_unitario'         => (float) $art['precio'],
                'subtotal'                => $subtotal,
            ]);
            $total += $subtotal;
        }

        $orden->update(['monto_total' => $total]);

        return redirect()->route('ADM.OrdenesCompra.show', $orden)
            ->with('success', "Orden de compra {$folio} creada.");
    }

    public function show(OrdenCompra $ordenCompra)
    {
        $ordenCompra->load('requisicion', 'articulos', 'cotizaciones', 'autorizadoPor', 'creadoPor');

        return view('modulos.adm.ordenes_compra.show', compact('ordenCompra'));
    }

    public function storeCotizacion(Request $request, OrdenCompra $ordenCompra)
    {
        $validated = $request->validate([
            'proveedor_nombre' => 'required|string|max:255',
            'proveedor_rfc'    => 'nullable|string|max:13',
            'monto_total'      => 'required|numeric|min:0.01',
            'fecha_cotizacion' => 'required|date',
            'documento'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($ordenCompra->cotizaciones()->count() >= 3) {
            return back()->with('error', 'Ya se adjuntaron 3 cotizaciones.');
        }

        $path = $request->file('documento')->store("cotizaciones/{$ordenCompra->id}", 'local');

        Cotizacion::create([
            'orden_compra_id'  => $ordenCompra->id,
            'proveedor_nombre' => $validated['proveedor_nombre'],
            'proveedor_rfc'    => $validated['proveedor_rfc'] ?? null,
            'monto_total'      => $validated['monto_total'],
            'fecha_cotizacion' => $validated['fecha_cotizacion'],
            'ruta_documento'   => $path,
        ]);

        if ($ordenCompra->cotizaciones()->count() >= 3) {
            $ordenCompra->update(['estatus' => 'cotizada']);
        }

        return back()->with('success', 'Cotización adjuntada.');
    }

    public function authorize(Request $request, OrdenCompra $ordenCompra)
    {
        $rol = $request->user()?->personal?->rol_clave;
        abort_if(!in_array($rol, ['director', 'director_admin', 'admin'], true), 403, 'Solo Dirección puede autorizar órdenes de compra.');

        // GATE: compras mayores requieren 3 cotizaciones
        if (!$ordenCompra->hasRequiredQuotations()) {
            return back()->with('error', 'Las compras mayores requieren al menos 3 cotizaciones adjuntas.');
        }

        if (!in_array($ordenCompra->estatus, ['cotizada', 'pendiente_cotizaciones'])) {
            return back()->with('error', 'La orden no está lista para autorización.');
        }

        $ordenCompra->update([
            'estatus'       => 'autorizada',
            'autorizado_por'=> $request->user()->id_usuario,
            'autorizado_en' => now(),
        ]);

        return back()->with('success', 'Orden de compra autorizada.');
    }

    public function destroy(OrdenCompra $ordenCompra)
    {
        if ($ordenCompra->estatus !== 'borrador') {
            return back()->with('error', 'Solo se pueden eliminar órdenes en estado borrador.');
        }

        $ordenCompra->articulos()->delete();
        $ordenCompra->cotizaciones()->delete();
        $ordenCompra->delete();

        return redirect()->route('ADM.OrdenesCompra.index')
            ->with('success', 'Orden de compra eliminada.');
    }
}
