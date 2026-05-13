<?php

namespace App\Http\Controllers\Modulos\MED;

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
    private function esJefeMedico(): bool
    {
        return auth()->user()->personal?->rol_clave === 'jefe_medico';
    }

    private function puedeVerTodas(): bool
    {
        $rolClave = auth()->user()->personal?->rol_clave ?? '';
        return in_array($rolClave, ['jefe_medico', 'director', 'director_admin'], true);
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $esJefeMedico = $this->esJefeMedico();
        $puedeVerTodas = $this->puedeVerTodas();

        $pendientesCount = 0;
        if ($esJefeMedico) {
            $pendientesCount = Requisicion::where('area_solicitante', 'Médico')
                ->where('estatus', 'pendiente_jefe')
                ->where('creado_por', '!=', $user->id_usuario)
                ->count();
        }

        $tab = $request->get('tab', 'mias');
        if (! $request->has('tab') && $esJefeMedico && $pendientesCount > 0) {
            $tab = 'pendientes';
        }

        $query = Requisicion::with('creadoPor.personal')
            ->withCount('articulos')
            ->where('area_solicitante', 'Médico')
            ->orderByDesc('fecha_solicitud');

        switch ($tab) {
            case 'pendientes':
                abort_if(! $esJefeMedico, 403);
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

        return view('modulos.med.requisiciones.index', compact(
            'requisiciones', 'tab', 'esJefeMedico', 'puedeVerTodas', 'pendientesCount'
        ));
    }

    public function create()
    {
        abort_if(! auth()->user()->hasPermission('medical', 'full'), 403);

        $suministros = Suministro::activos()
            ->categoriasMedicas()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'descripcion', 'precio_referencia']);

        $esJefeMedico = $this->esJefeMedico();
        $jefeMedico = Personal::jefeMedicoActivo();

        return view('modulos.med.requisiciones.create', compact(
            'suministros', 'esJefeMedico', 'jefeMedico'
        ));
    }

    public function store(Request $request)
    {
        abort_if(! auth()->user()->hasPermission('medical', 'full'), 403);

        $esJefeMedico = $this->esJefeMedico();
        $accion = $request->input('accion', 'enviar');

        $rules = [
            'justificacion'               => ['nullable', 'string'],
            'fecha_necesaria'             => ['nullable', 'date'],
            'articulos'                   => ['required', 'array', 'min:1'],
            'articulos.*.nombre_producto' => ['required', 'string', 'max:200'],
            'articulos.*.unidad'          => ['required', 'string', 'max:50'],
            'articulos.*.descripcion'     => ['nullable', 'string', 'max:255'],
            'articulos.*.cantidad'        => ['required', 'integer', 'min:1'],
            'articulos.*.suministro_id'   => ['nullable', 'exists:suministros,id'],
            'articulos.*.precio_unitario' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
        ];

        if ($accion === 'enviar') {
            $rules['fecha_necesaria'] = ['required', 'date', 'after_or_equal:today'];
        }

        $validated = $request->validate($rules, [
            'fecha_necesaria.required'             => 'La fecha necesaria es obligatoria para enviar la requisición.',
            'fecha_necesaria.after_or_equal'       => 'La fecha necesaria no puede ser anterior a hoy.',
            'justificacion.required'               => 'La justificación clínica es obligatoria.',
            'justificacion.min'                    => 'La justificación debe tener al menos 10 caracteres.',
            'articulos.required'                   => 'Agrega al menos un artículo a la requisición.',
            'articulos.min'                        => 'Agrega al menos un artículo a la requisición.',
            'articulos.*.nombre_producto.required' => 'El nombre del artículo es obligatorio.',
            'articulos.*.cantidad.required'        => 'La cantidad es obligatoria.',
            'articulos.*.cantidad.min'             => 'La cantidad debe ser mayor a cero.',
            'articulos.*.unidad.required'          => 'La unidad de medida es obligatoria.',
        ]);

        // Validación: justificación mínima 30 chars cuando hay medicamentos
        $tieneMedicamento = collect($validated['articulos'])->contains(function ($art) {
            if (empty($art['suministro_id'])) return false;
            $sum = Suministro::find($art['suministro_id']);
            return $sum && in_array($sum->categoria, ['medicamento', 'medicamento_controlado']);
        });

        if ($tieneMedicamento && strlen(trim($validated['justificacion'] ?? '')) < 30) {
            return back()
                ->withErrors(['justificacion' => 'Al incluir medicamentos, la justificación debe detallar diagnóstico, dosis y duración prevista (mínimo 30 caracteres).'])
                ->withInput();
        }

        // Generar folio (único por año)
        $anio = now()->year;
        $last = Requisicion::where('folio_requisicion', 'like', "REQ-{$anio}-%")
            ->orderByDesc('folio_requisicion')
            ->value('folio_requisicion');
        $num = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('REQ-%d-%04d', $anio, $num);

        $consecutivo = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;
        $user = auth()->user();

        // Calcular total estimado
        $totalEstimado = null;
        $suma = 0.0;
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

        // Flujo bifurcado por rol
        if ($accion === 'borrador') {
            $estatus = 'borrador';
            $aprobacionJefe = false;
            $jefeAprobadoEn = null;
        } elseif ($esJefeMedico) {
            $estatus = 'pendiente_administracion';
            $aprobacionJefe = true;
            $jefeAprobadoEn = now();
        } else {
            $jefeMedico = Personal::jefeMedicoActivo();
            if (! $jefeMedico) {
                return back()
                    ->withErrors(['_jefe' => 'No hay Jefe del Departamento Médico asignado. Guarda como borrador y solicita a Dirección que asigne uno.'])
                    ->withInput();
            }
            $estatus = 'pendiente_jefe';
            $aprobacionJefe = false;
            $jefeAprobadoEn = null;
        }

        $requisicion = Requisicion::create([
            'folio_requisicion'     => $folio,
            'fecha_solicitud'       => now()->toDateString(),
            'fecha_necesaria'       => $validated['fecha_necesaria'] ?? null,
            'area_solicitante'      => 'Médico',
            'numero_consecutivo'    => $consecutivo,
            'justificacion'         => $validated['justificacion'],
            'total_estimado'        => $totalEstimado,
            'estatus'               => $estatus,
            'aprobacion_jefe_area'  => $aprobacionJefe,
            'jefe_area_usuario_id'  => null,
            'jefe_area_aprobado_en' => $jefeAprobadoEn,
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

        // Notificación in-app al Jefe Médico
        if ($estatus === 'pendiente_jefe') {
            $jefe = Personal::jefeMedicoActivo();
            if ($jefe) {
                $desc = "{$user->name} solicitó {$folio}";
                if ($totalEstimado !== null) {
                    $desc .= ' por $' . number_format($totalEstimado, 2) . ' MXN';
                }
                $desc .= '.';
                DB::table('notificaciones_jefe')->insert([
                    'tipo'           => 'requisicion_med_pendiente',
                    'titulo'         => 'Requisición médica pendiente de aprobación',
                    'descripcion'    => $desc,
                    'para_rol'       => 'jefe_medico',
                    'solicitado_por' => $user->id_usuario,
                    'referencia_id'  => $requisicion->id,
                    'estatus'        => 'pendiente',
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
        }

        $mensaje = match ($estatus) {
            'borrador'                 => "Borrador {$folio} guardado.",
            'pendiente_administracion' => "Requisición {$folio} enviada a Recursos Materiales.",
            'pendiente_jefe'           => "Requisición {$folio} enviada al Jefe Médico para su revisión.",
            default                    => "Requisición {$folio} creada.",
        };

        return redirect()->route('MED.Requisiciones.show', $requisicion)
            ->with('success', $mensaje);
    }

    public function show(Requisicion $requisicion)
    {
        abort_if($requisicion->area_solicitante !== 'Médico', 403);

        $requisicion->load([
            'articulos.suministro',
            'creadoPor.personal',
        ]);

        $esJefeMedico = $this->esJefeMedico();
        $puedeAprobar = $esJefeMedico && $requisicion->estatus === 'pendiente_jefe';
        $esCreador = $requisicion->creado_por === auth()->user()->id_usuario;

        return view('modulos.med.requisiciones.show', compact(
            'requisicion', 'esJefeMedico', 'puedeAprobar', 'esCreador'
        ));
    }

    public function approve(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->esJefeMedico(), 403);
        abort_if($requisicion->area_solicitante !== 'Médico', 403);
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
            return redirect()->route('MED.Requisiciones.show', $requisicion)
                ->with('success', 'Requisición rechazada — todos los artículos fueron rechazados.');
        }

        return redirect()->route('MED.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada y enviada a Recursos Materiales.");
    }

    public function reject(Requisicion $requisicion, Request $request)
    {
        abort_if(! $this->esJefeMedico(), 403);
        abort_if($requisicion->area_solicitante !== 'Médico', 403);
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);

        $request->validate([
            'motivo_rechazo' => ['required', 'string', 'min:15', 'max:500'],
        ], [
            'motivo_rechazo.required' => 'El motivo de rechazo es obligatorio.',
            'motivo_rechazo.min'      => 'El motivo debe tener al menos 15 caracteres.',
        ]);

        $requisicion->update([
            'estatus'            => 'rechazada',
            'motivo_rechazo'     => $request->motivo_rechazo,
            'rechazada_en_nivel' => 'jefe',
        ]);

        return redirect()->route('MED.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} rechazada.");
    }

    public function destroy(Requisicion $requisicion)
    {
        abort_if($requisicion->area_solicitante !== 'Médico', 403);
        abort_if($requisicion->estatus !== 'borrador', 422);
        abort_if(
            $requisicion->creado_por !== auth()->user()->id_usuario && ! $this->esJefeMedico(),
            403
        );

        $folio = $requisicion->folio_requisicion;
        $requisicion->delete();

        return redirect()->route('MED.Requisiciones.index')
            ->with('success', "Borrador {$folio} eliminado.");
    }

    public function quickStoreSuministro(Request $request): JsonResponse
    {
        abort_if(! auth()->user()->hasPermission('medical', 'full'), 403);

        $validated = $request->validate([
            'clave'             => ['required', 'string', 'max:30', 'unique:suministros,clave'],
            'nombre'            => ['required', 'string', 'max:255'],
            'descripcion'       => ['nullable', 'string', 'max:1000'],
            'categoria'         => ['required', 'string', 'in:' . implode(',', Suministro::CATEGORIAS_MEDICAS)],
            'unidad'            => ['required', 'string', 'max:50'],
            'precio_referencia' => ['nullable', 'numeric', 'min:0'],
        ], [
            'clave.required'    => 'La clave es obligatoria.',
            'clave.unique'      => 'Ya existe un suministro con esa clave.',
            'clave.max'         => 'La clave no puede tener más de 30 caracteres.',
            'nombre.required'   => 'El nombre del artículo es obligatorio.',
            'categoria.required'=> 'Selecciona una categoría médica.',
            'categoria.in'      => 'La categoría debe pertenecer al catálogo médico.',
            'unidad.required'   => 'La unidad de medida es obligatoria.',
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
