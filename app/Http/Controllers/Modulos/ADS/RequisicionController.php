<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\Request;

class RequisicionController extends Controller
{
    public function index(Request $request)
    {
        $query = Requisicion::with('creadoPor')
            ->withCount('articulos')
            ->where('area_solicitante', 'Admisiones');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $requisiciones = $query->orderByDesc('fecha_solicitud')->paginate(15);

        return view('modulos.ads.requisiciones.index', compact('requisiciones'));
    }

    public function create()
    {
        $suministros = Suministro::activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad']);

        return view('modulos.ads.requisiciones.create', compact('suministros'));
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

        $anio = now()->year;
        $last = Requisicion::where('folio_requisicion', 'like', "ADS-REQ-{$anio}-%")
            ->orderByDesc('folio_requisicion')->value('folio_requisicion');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('ADS-REQ-%d-%04d', $anio, $num);

        $consecutive = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;

        $requisicion = Requisicion::create([
            'folio_requisicion'  => $folio,
            'fecha_solicitud'    => now()->toDateString(),
            'area_solicitante'   => 'Admisiones',
            'numero_consecutivo' => $consecutive,
            'justificacion'      => $validated['justificacion'],
            'estatus'            => 'pendiente_administracion',
            'creado_por'         => $request->user()->id_usuario,
        ]);

        foreach ($validated['articulos'] as $art) {
            ArticuloRequisicion::create([
                'requisicion_id'      => $requisicion->id,
                'suministro_id'       => $art['suministro_id'] ?? null,
                'descripcion'         => $art['descripcion'],
                'unidad'              => $art['unidad'],
                'cantidad_solicitada' => (int) $art['cantidad'],
            ]);
        }

        return redirect()->route('ADS.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$folio} enviada a Administración.");
    }

    public function show(Requisicion $requisicion)
    {
        abort_if($requisicion->area_solicitante !== 'Admisiones', 404);

        $requisicion->load('articulos', 'administracion', 'direccion', 'creadoPor');

        return view('modulos.ads.requisiciones.show', compact('requisicion'));
    }
}
