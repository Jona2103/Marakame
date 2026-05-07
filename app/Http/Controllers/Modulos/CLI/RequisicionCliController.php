<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\Request;

class RequisicionCliController extends Controller
{
    public function index()
    {
        $requisiciones = Requisicion::with('creadoPor.personal')
            ->withCount('articulos')
            ->whereRaw("LOWER(area_solicitante) LIKE 'cl%nico'")
            ->orderByDesc('fecha_solicitud')
            ->paginate(15);

        return view('modulos.cli.requisiciones.index', compact('requisiciones'));
    }

    public function create()
    {
        $suministros = Suministro::activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad']);

        return view('modulos.cli.requisiciones.create', compact('suministros'));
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

        $consecutive  = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;
        // id_usuario es UUID (char 36) en tabla usuarios — se usa para creado_por
        // jefe_area_usuario_id es bigint FK a users.id legacy, se deja null
        $usuarioUuid = $request->user()->id_usuario;

        // Jefe clínico auto-aprueba su propio nivel; llega directo a Recursos Materiales
        $requisicion = Requisicion::create([
            'folio_requisicion'     => $folio,
            'fecha_solicitud'       => now()->toDateString(),
            'area_solicitante'      => 'Clínico',
            'numero_consecutivo'    => $consecutive,
            'justificacion'         => $validated['justificacion'],
            'estatus'               => 'pendiente_administracion',
            'aprobacion_jefe_area'  => true,
            'jefe_area_usuario_id'  => null,
            'jefe_area_aprobado_en' => now(),
            'creado_por'            => $usuarioUuid,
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

        return redirect()->route('CLI.Requisiciones.index')
            ->with('success', "Requisición {$folio} enviada a Recursos Materiales para su aprobación.");
    }

    public function show(Requisicion $requisicion)
    {
        $requisicion->load([
            'articulos.suministro',
            'creadoPor.personal',
            'jefeArea.personal',
            'administracion.personal',
            'direccion.personal',
        ]);

        return view('modulos.cli.requisiciones.show', compact('requisicion'));
    }

    public function approve(Requisicion $requisicion)
    {
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);

        $requisicion->update([
            'aprobacion_jefe_area'  => true,
            'jefe_area_aprobado_en' => now(),
            'estatus'               => 'pendiente_administracion',
        ]);

        return redirect()->route('CLI.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada y enviada a Recursos Materiales.");
    }

    public function reject(Requisicion $requisicion)
    {
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);

        $requisicion->update(['estatus' => 'rechazada']);

        return redirect()->route('CLI.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} rechazada.");
    }
}
