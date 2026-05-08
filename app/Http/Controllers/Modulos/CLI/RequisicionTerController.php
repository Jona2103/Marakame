<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\Request;

class RequisicionTerController extends Controller
{
    public function index()
    {
        $uuid = auth()->user()->id_usuario;

        $requisiciones = Requisicion::with('creadoPor')
            ->withCount('articulos')
            ->where('creado_por', $uuid)
            ->orderByDesc('fecha_solicitud')
            ->paginate(15);

        $total      = Requisicion::where('creado_por', $uuid)->count();
        $pendientes = Requisicion::where('creado_por', $uuid)->where('estatus', 'pendiente_jefe')->count();
        $aprobadas  = Requisicion::where('creado_por', $uuid)->where('estatus', 'aprobada')->count();

        return view('modulos.cli.ter.requisiciones.index', compact(
            'requisiciones', 'total', 'pendientes', 'aprobadas'
        ));
    }

    public function create()
    {
        $suministros = Suministro::activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad']);

        return view('modulos.cli.ter.requisiciones.create', compact('suministros'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'justificacion'             => 'required|string',
            'articulos'                 => 'required|array|min:1',
            'articulos.*.descripcion'   => 'required|string|max:255',
            'articulos.*.unidad'        => 'required|string|max:50',
            'articulos.*.cantidad'      => 'required|integer|min:1',
            'articulos.*.suministro_id' => 'nullable|exists:suministros,id',
        ]);

        $anio  = now()->year;
        $last  = Requisicion::where('folio_requisicion', 'like', "REQ-{$anio}-%")
            ->orderByDesc('folio_requisicion')->value('folio_requisicion');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('REQ-%d-%04d', $anio, $num);

        $consecutive = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;

        $requisicion = Requisicion::create([
            'folio_requisicion'  => $folio,
            'fecha_solicitud'    => now()->toDateString(),
            'area_solicitante'   => 'Clínico',
            'numero_consecutivo' => $consecutive,
            'justificacion'      => $validated['justificacion'],
            'estatus'            => 'pendiente_jefe',
            'creado_por'         => auth()->user()->id_usuario,
        ]);

        foreach ($validated['articulos'] as $art) {
            ArticuloRequisicion::create([
                'requisicion_id'      => $requisicion->id,
                'suministro_id'       => $art['suministro_id'] ?: null,
                'descripcion'         => $art['descripcion'],
                'unidad'              => $art['unidad'],
                'cantidad_solicitada' => (int) $art['cantidad'],
            ]);
        }

        return redirect()->route('CLI.TerRequisiciones.index')
            ->with('success', "Solicitud {$folio} enviada al Jefe Clínico para revisión.");
    }

    public function show(Requisicion $requisicion)
    {
        $rolClave = auth()->user()?->personal?->rol_clave ?? '';

        if ($rolClave === 'jefe_clinico') {
            return redirect()->route('CLI.Requisiciones.show', $requisicion);
        }

        abort_if($requisicion->creado_por !== auth()->user()->id_usuario, 403);
        $requisicion->load('articulos.suministro', 'creadoPor');

        return view('modulos.cli.ter.requisiciones.show', compact('requisicion'));
    }
}