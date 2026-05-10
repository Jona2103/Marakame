<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RequisicionController extends Controller
{
    private function puedeVerTodas(): bool
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        return in_array($rolClave, ['jefa_admisiones', 'director', 'director_admin'], true);
    }

    public function index(Request $request)
    {
        $user          = auth()->user();
        $puedeVerTodas = $this->puedeVerTodas();
        $tab           = $request->get('tab', 'mias');

        $query = Requisicion::with('creadoPor.personal')
            ->withCount('articulos')
            ->where('area_solicitante', 'Admisiones')
            ->orderByDesc('fecha_solicitud');

        if ($tab === 'todas') {
            abort_if(! $puedeVerTodas, 403);
        } else {
            $tab = 'mias';
            $query->where('creado_por', $user->id_usuario);
        }

        $requisiciones = $query->paginate(15)->withQueryString();

        return view('modulos.ads.requisiciones.index', compact(
            'requisiciones', 'tab', 'puedeVerTodas'
        ));
    }

    public function create()
    {
        abort_if(! auth()->user()->hasPermission('admissions', 'full'), 403);

        $suministros = Suministro::activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'descripcion', 'precio_referencia']);

        return view('modulos.ads.requisiciones.create', compact('suministros'));
    }

    public function store(Request $request)
    {
        abort_if(! auth()->user()->hasPermission('admissions', 'full'), 403);

        $validated = $request->validate([
            'justificacion'               => ['required', 'string', 'min:10'],
            'fecha_necesaria'             => ['required', 'date', 'after_or_equal:today'],
            'articulos'                   => ['required', 'array', 'min:1'],
            'articulos.*.nombre_producto' => ['required', 'string', 'max:200'],
            'articulos.*.unidad'          => ['required', 'string', 'max:50'],
            'articulos.*.descripcion'     => ['nullable', 'string', 'max:255'],
            'articulos.*.cantidad'        => ['required', 'integer', 'min:1'],
            'articulos.*.suministro_id'   => ['nullable', 'exists:suministros,id'],
            'articulos.*.precio_unitario' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
        ], [
            'fecha_necesaria.required'             => 'La fecha necesaria es obligatoria.',
            'fecha_necesaria.after_or_equal'       => 'La fecha necesaria no puede ser anterior a hoy.',
            'justificacion.required'               => 'La justificación es obligatoria.',
            'justificacion.min'                    => 'La justificación debe tener al menos 10 caracteres.',
            'articulos.required'                   => 'Agrega al menos un artículo a la requisición.',
            'articulos.min'                        => 'Agrega al menos un artículo a la requisición.',
            'articulos.*.nombre_producto.required' => 'El nombre del artículo es obligatorio.',
            'articulos.*.cantidad.required'        => 'La cantidad es obligatoria.',
            'articulos.*.cantidad.min'             => 'La cantidad debe ser mayor a cero.',
            'articulos.*.unidad.required'          => 'La unidad de medida es obligatoria.',
        ]);

        $anio = now()->year;
        $last = Requisicion::where('folio_requisicion', 'like', "ADS-REQ-{$anio}-%")
            ->orderByDesc('folio_requisicion')
            ->value('folio_requisicion');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('ADS-REQ-%d-%04d', $anio, $num);

        $consecutivo = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;
        $user        = auth()->user();

        $totalEstimado  = null;
        $suma           = 0.0;
        $todosSinPrecio = true;
        foreach ($validated['articulos'] as $art) {
            if (! empty($art['precio_unitario'] ?? null)) {
                $suma += (float) $art['precio_unitario'] * (int) $art['cantidad'];
                $todosSinPrecio = false;
            }
        }
        if (! $todosSinPrecio) {
            $totalEstimado = $suma;
        }

        $requisicion = Requisicion::create([
            'folio_requisicion'  => $folio,
            'fecha_solicitud'    => now()->toDateString(),
            'fecha_necesaria'    => $validated['fecha_necesaria'],
            'area_solicitante'   => 'Admisiones',
            'numero_consecutivo' => $consecutivo,
            'justificacion'      => $validated['justificacion'],
            'total_estimado'     => $totalEstimado,
            'estatus'            => 'pendiente_administracion',
            'creado_por'         => $user->id_usuario,
        ]);

        foreach ($validated['articulos'] as $art) {
            ArticuloRequisicion::create([
                'requisicion_id'      => $requisicion->id,
                'suministro_id'       => $art['suministro_id'] ?: null,
                'nombre_producto'     => $art['nombre_producto'],
                'descripcion'         => $art['descripcion'] ?? null,
                'unidad'              => $art['unidad'],
                'cantidad_solicitada' => (int) $art['cantidad'],
                'precio_unitario'     => $art['precio_unitario'] ?? null,
            ]);
        }

        return redirect()->route('ADS.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$folio} enviada a Recursos Materiales.");
    }

    public function show(Requisicion $requisicion)
    {
        abort_if($requisicion->area_solicitante !== 'Admisiones', 403);

        $requisicion->load([
            'articulos.suministro',
            'creadoPor.personal',
        ]);

        $esCreador = $requisicion->creado_por === auth()->user()->id_usuario;

        return view('modulos.ads.requisiciones.show', compact('requisicion', 'esCreador'));
    }

    public function quickStoreSuministro(Request $request): JsonResponse
    {
        abort_if(! auth()->user()->hasPermission('admissions', 'full'), 403);

        $categorias = Suministro::CATEGORIAS;

        $validated = $request->validate([
            'clave'             => ['required', 'string', 'max:30', 'unique:suministros,clave'],
            'nombre'            => ['required', 'string', 'max:255'],
            'descripcion'       => ['nullable', 'string', 'max:1000'],
            'categoria'         => ['required', 'string', 'in:' . implode(',', $categorias)],
            'unidad'            => ['required', 'string', 'max:50'],
            'precio_referencia' => ['nullable', 'numeric', 'min:0'],
        ], [
            'clave.required'     => 'La clave es obligatoria.',
            'clave.unique'       => 'Ya existe un suministro con esa clave.',
            'clave.max'          => 'La clave no puede tener más de 30 caracteres.',
            'nombre.required'    => 'El nombre del artículo es obligatorio.',
            'categoria.required' => 'Selecciona una categoría.',
            'categoria.in'       => 'La categoría no es válida.',
            'unidad.required'    => 'La unidad de medida es obligatoria.',
        ]);

        $suministro = Suministro::create([
            'clave'             => $validated['clave'],
            'nombre'            => $validated['nombre'],
            'descripcion'       => $validated['descripcion'] ?? null,
            'categoria'         => $validated['categoria'],
            'unidad'            => $validated['unidad'],
            'precio_referencia' => $validated['precio_referencia'] ?? null,
            'activo'            => true,
        ]);

        return response()->json([
            'success'    => true,
            'suministro' => [
                'id'                => $suministro->id,
                'clave'             => $suministro->clave,
                'nombre'            => $suministro->nombre,
                'descripcion'       => $suministro->descripcion,
                'categoria'         => $suministro->categoria,
                'unidad'            => $suministro->unidad,
                'precio_referencia' => $suministro->precio_referencia !== null
                    ? (float) $suministro->precio_referencia
                    : null,
            ],
        ], 201);
    }
}
