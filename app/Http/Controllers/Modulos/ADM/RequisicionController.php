<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\Request;

class RequisicionController extends Controller
{
    public function index(Request $request)
    {
        $query = Requisicion::with('creadoPor')->withCount('articulos');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $requisiciones = $query->orderByDesc('fecha_solicitud')->paginate(20);

        // Conteos para KPI
        $pendientes = Requisicion::whereIn('estatus', ['pendiente_jefe', 'pendiente_administracion', 'pendiente_direccion'])->count();
        $aprobadas  = Requisicion::where('estatus', 'aprobada')->count();
        $rechazadas = Requisicion::where('estatus', 'rechazada')->count();
        $total      = Requisicion::count();

        return view('modulos.adm.requisiciones.index', compact(
            'requisiciones', 'pendientes', 'aprobadas', 'rechazadas', 'total'
        ));
    }

    public function create()
    {
        $areas = ['Almacén', 'Clínico', 'Médico', 'Admisiones', 'Administración', 'Dirección'];

        $suministros = Suministro::activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad']);

        return view('modulos.adm.requisiciones.create', compact('areas', 'suministros'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_solicitante'          => 'required|string|max:100',
            'justificacion'             => 'required|string',
            'articulos'                 => 'required|array|min:1',
            'articulos.*.descripcion'   => 'required|string|max:255',
            'articulos.*.unidad'        => 'required|string|max:50',
            'articulos.*.cantidad'      => 'required|integer|min:1',
            'articulos.*.suministro_id' => 'nullable|exists:suministros,id',
        ]);

        $anio = now()->year;
        $last = Requisicion::where('folio_requisicion', 'like', "REQ-{$anio}-%")
            ->orderByDesc('folio_requisicion')->value('folio_requisicion');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('REQ-%d-%04d', $anio, $num);

        $consecutive = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;

        $requisicion = Requisicion::create([
            'folio_requisicion'  => $folio,
            'fecha_solicitud'    => now()->toDateString(),
            'area_solicitante'   => $validated['area_solicitante'],
            'numero_consecutivo' => $consecutive,
            'justificacion'      => $validated['justificacion'],
            'estatus'            => 'pendiente_jefe',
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

        return redirect()->route('ADM.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$folio} enviada para aprobación.");
    }

    public function show(Requisicion $requisicion)
    {
        $requisicion->load('articulos.suministro', 'jefeArea', 'administracion', 'direccion', 'creadoPor');

        return view('modulos.adm.requisiciones.show', compact('requisicion'));
    }

    public function approve(Request $request, Requisicion $requisicion, string $nivel)
    {
        if (!$requisicion->canBeApproved($nivel)) {
            return back()->with('error', 'La requisición no está en el estado correcto para esta aprobación.');
        }

        $now = now();

        // *_usuario_id son bigint FK legacy; el sistema usa UUID (tabla usuarios),
        // se omiten para evitar error de tipo. Booleanos + timestamps son suficientes.
        $updates = match ($nivel) {
            'jefe_area' => [
                'aprobacion_jefe_area'  => true,
                'jefe_area_aprobado_en' => $now,
                'estatus'               => 'pendiente_administracion',
            ],
            'administracion' => [
                'aprobacion_administracion'  => true,
                'administracion_aprobado_en' => $now,
                'estatus'                    => 'pendiente_direccion',
            ],
            'direccion' => [
                'aprobacion_direccion'  => true,
                'direccion_aprobado_en' => $now,
                'estatus'               => 'aprobada',
            ],
            default => null,
        };

        if (!$updates) {
            return back()->with('error', 'Nivel de aprobación no válido.');
        }

        $requisicion->update($updates);

        // Guardar cantidades aprobadas por artículo (paso administracion)
        if ($nivel === 'administracion' && $request->has('cantidades')) {
            foreach ($request->input('cantidades', []) as $artId => $cant) {
                ArticuloRequisicion::where('id', $artId)
                    ->where('requisicion_id', $requisicion->id)
                    ->update(['cantidad_aprobada' => max(0, (int) $cant)]);
            }
        }

        return back()->with('success', 'Aprobación registrada correctamente.');
    }

    public function reject(Request $request, Requisicion $requisicion)
    {
        if (!in_array($requisicion->estatus, ['pendiente_jefe', 'pendiente_administracion', 'pendiente_direccion'])) {
            return back()->with('error', 'Esta requisición ya no puede ser rechazada.');
        }

        $requisicion->update(['estatus' => 'rechazada']);

        return back()->with('success', 'Requisición rechazada.');
    }

    public function destroy(Requisicion $requisicion)
    {
        if ($requisicion->estatus !== 'borrador') {
            return back()->with('error', 'Solo se pueden eliminar requisiciones en estado borrador.');
        }

        $requisicion->articulos()->delete();
        $requisicion->delete();

        return redirect()->route('ADM.Requisiciones.index')
            ->with('success', 'Requisición eliminada.');
    }
}
