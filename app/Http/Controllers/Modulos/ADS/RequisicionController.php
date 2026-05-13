<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Personal;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequisicionController extends Controller
{
    private function esJefaAdmisiones(): bool
    {
        return auth()->user()?->personal?->rol_clave === 'jefa_admisiones';
    }

    private function puedeVerTodas(): bool
    {
        $rolClave = auth()->user()?->personal?->rol_clave ?? '';
        return in_array($rolClave, ['jefa_admisiones', 'director', 'director_admin'], true);
    }

    public function index(Request $request)
    {
        $user            = auth()->user();
        $esJefa          = $this->esJefaAdmisiones();
        $puedeVerTodas   = $this->puedeVerTodas();

        $pendientesCount = 0;
        if ($esJefa) {
            $pendientesCount = Requisicion::where('area_solicitante', 'Admisiones')
                ->where('estatus', 'pendiente_jefe')
                ->where('creado_por', '!=', $user->id_usuario)
                ->count();
        }

        $tab = $request->get('tab', 'mias');
        if (! $request->has('tab') && $esJefa && $pendientesCount > 0) {
            $tab = 'pendientes';
        }

        $query = Requisicion::with('creadoPor.personal')
            ->withCount('articulos')
            ->where('area_solicitante', 'Admisiones')
            ->orderByDesc('fecha_solicitud');

        switch ($tab) {
            case 'pendientes':
                abort_if(! $esJefa, 403);
                $query->where('estatus', 'pendiente_jefe')
                      ->where('creado_por', '!=', $user->id_usuario);
                break;
            case 'todas':
                abort_if(! $puedeVerTodas, 403);
                break;
            default:
                $tab = 'mias';
                $query->where('creado_por', $user->id_usuario);
        }

        $requisiciones = $query->paginate(15)->withQueryString();

        return view('modulos.ads.requisiciones.index', compact(
            'requisiciones', 'tab', 'puedeVerTodas', 'esJefa', 'pendientesCount'
        ));
    }

    public function create()
    {
        abort_if(! auth()->user()->hasPermission('admissions', 'full'), 403);

        $suministros = Suministro::activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'descripcion', 'precio_referencia']);

        $esJefa          = $this->esJefaAdmisiones();
        $jefaAdmisiones  = Personal::jefaAdmisionesActiva();

        return view('modulos.ads.requisiciones.create', compact(
            'suministros', 'esJefa', 'jefaAdmisiones'
        ));
    }

    public function store(Request $request)
    {
        abort_if(! auth()->user()->hasPermission('admissions', 'full'), 403);

        $esJefa = $this->esJefaAdmisiones();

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

        if ($esJefa) {
            $estatus        = 'pendiente_administracion';
            $aprobacionJefe = true;
            $jefeAprobadoEn = now();
        } else {
            $jefa = Personal::jefaAdmisionesActiva();
            if (! $jefa) {
                return back()
                    ->withErrors(['_jefe' => 'No hay Jefa de Admisiones asignada. Solicita a Dirección que asigne una antes de enviar la requisición.'])
                    ->withInput();
            }
            $estatus        = 'pendiente_jefe';
            $aprobacionJefe = false;
            $jefeAprobadoEn = null;
        }

        $requisicion = Requisicion::create([
            'folio_requisicion'     => $folio,
            'fecha_solicitud'       => now()->toDateString(),
            'fecha_necesaria'       => $validated['fecha_necesaria'],
            'area_solicitante'      => 'Admisiones',
            'numero_consecutivo'    => $consecutivo,
            'justificacion'         => $validated['justificacion'],
            'total_estimado'        => $totalEstimado,
            'estatus'               => $estatus,
            'aprobacion_jefe_area'  => $aprobacionJefe,
            'jefe_area_aprobado_en' => $jefeAprobadoEn,
            'jefe_area_usuario_id'  => null,
            'creado_por'            => $user->id_usuario,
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

        if ($estatus === 'pendiente_jefe') {
            $desc = "{$user->name} solicitó {$folio}";
            if ($totalEstimado !== null) {
                $desc .= ' por $' . number_format($totalEstimado, 2) . ' MXN';
            }
            $desc .= '.';
            DB::table('notificaciones_jefe')->insert([
                'tipo'           => 'requisicion_ads_pendiente',
                'titulo'         => 'Requisición de Admisiones pendiente de aprobación',
                'descripcion'    => $desc,
                'para_rol'       => 'jefa_admisiones',
                'solicitado_por' => $user->id_usuario,
                'referencia_id'  => $requisicion->id,
                'estatus'        => 'pendiente',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        $msg = $estatus === 'pendiente_administracion'
            ? "Requisición {$folio} enviada a Recursos Materiales."
            : "Requisición {$folio} enviada a la Jefa de Admisiones para su revisión.";

        return redirect()->route('ADS.Requisiciones.show', $requisicion)
            ->with('success', $msg);
    }

    public function show(Requisicion $requisicion)
    {
        abort_if($requisicion->area_solicitante !== 'Admisiones', 403);

        $requisicion->load([
            'articulos.suministro',
            'creadoPor.personal',
        ]);

        $esJefa       = $this->esJefaAdmisiones();
        $esCreador    = $requisicion->creado_por === auth()->user()->id_usuario;
        $puedeAprobar = $esJefa && $requisicion->estatus === 'pendiente_jefe';

        return view('modulos.ads.requisiciones.show', compact(
            'requisicion', 'esCreador', 'esJefa', 'puedeAprobar'
        ));
    }

    public function approve(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->esJefaAdmisiones(), 403);
        abort_if($requisicion->area_solicitante !== 'Admisiones', 403);
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);

        $request->validate([
            'cantidades'           => ['nullable', 'array'],
            'cantidades.*'         => ['nullable', 'integer', 'min:0'],
            'rechazar_articulos'   => ['nullable', 'array'],
            'rechazar_articulos.*' => ['integer', 'exists:articulos_requisicion,id'],
        ]);

        $userId      = auth()->user()->id_usuario;
        $rechazarIds = $request->input('rechazar_articulos', []);
        $cantidades  = $request->input('cantidades', []);

        DB::transaction(function () use ($requisicion, $rechazarIds, $cantidades, $userId) {
            if (!empty($rechazarIds)) {
                ArticuloRequisicion::where('requisicion_id', $requisicion->id)
                    ->whereIn('id', $rechazarIds)
                    ->where('estatus_articulo', '!=', 'rechazado')
                    ->update([
                        'estatus_articulo'   => 'rechazado',
                        'rechazado_en_nivel' => 'jefe',
                        'rechazado_por'      => $userId,
                    ]);
            }

            foreach ($cantidades as $artId => $cant) {
                $art = ArticuloRequisicion::where('id', $artId)
                    ->where('requisicion_id', $requisicion->id)
                    ->where('estatus_articulo', '!=', 'rechazado')
                    ->first();
                if (!$art) continue;

                $cantValidada = max(0, min((int) $cant, $art->cantidad_solicitada));
                if ($cantValidada === 0) {
                    $art->update([
                        'estatus_articulo'   => 'rechazado',
                        'rechazado_en_nivel' => 'jefe',
                        'rechazado_por'      => $userId,
                    ]);
                    continue;
                }
                $art->update([
                    'cantidad_aprobada_jefe' => $cantValidada,
                    'cantidad_aprobada'      => $cantValidada,
                    'estatus_articulo'       => 'aprobado',
                ]);
            }

            $requisicion->articulos()
                ->where('estatus_articulo', 'pendiente')
                ->each(function ($art) {
                    $art->update([
                        'cantidad_aprobada_jefe' => $art->cantidad_solicitada,
                        'cantidad_aprobada'      => $art->cantidad_solicitada,
                        'estatus_articulo'       => 'aprobado',
                    ]);
                });

            $activeCount = $requisicion->articulos()->where('estatus_articulo', '!=', 'rechazado')->count();
            if ($activeCount === 0) {
                $requisicion->update([
                    'estatus'            => 'rechazada',
                    'motivo_rechazo'     => 'Todos los artículos fueron rechazados.',
                    'rechazada_en_nivel' => 'jefe',
                ]);
                return;
            }

            $requisicion->update([
                'aprobacion_jefe_area'  => true,
                'jefe_area_aprobado_en' => now(),
                'estatus'               => 'pendiente_administracion',
            ]);
        });

        $requisicion->refresh();
        if ($requisicion->estatus === 'rechazada') {
            return redirect()->route('ADS.Requisiciones.show', $requisicion)
                ->with('success', 'Requisición rechazada — todos los artículos fueron rechazados.');
        }

        return redirect()->route('ADS.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada y enviada a Recursos Materiales.");
    }

    public function reject(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->esJefaAdmisiones(), 403);
        abort_if($requisicion->area_solicitante !== 'Admisiones', 403);
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);

        $request->validate([
            'motivo_rechazo' => ['required', 'string', 'min:15', 'max:500'],
        ], [
            'motivo_rechazo.required' => 'El motivo de rechazo es obligatorio.',
            'motivo_rechazo.min'      => 'El motivo debe tener al menos 15 caracteres.',
        ]);

        $requisicion->update([
            'estatus'            => 'rechazada',
            'motivo_rechazo'     => $request->input('motivo_rechazo'),
            'rechazada_en_nivel' => 'jefe',
        ]);

        return redirect()->route('ADS.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} rechazada.");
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
