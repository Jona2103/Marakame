<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Personal;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequisicionCliController extends Controller
{
    private function esJefeClinIco(): bool
    {
        return auth()->user()?->personal?->rol_clave === 'jefe_clinico';
    }

    private function puedeVerTodas(): bool
    {
        $rolClave = auth()->user()?->personal?->rol_clave ?? '';
        return in_array($rolClave, ['jefe_clinico', 'director', 'director_admin'], true);
    }

    public function index(Request $request)
    {
        $user           = auth()->user();
        $esJefeClinIco  = $this->esJefeClinIco();
        $puedeVerTodas  = $this->puedeVerTodas();
        $tab            = $request->get('tab', 'mias');

        $query = Requisicion::with('creadoPor.personal')
            ->where('area_solicitante', 'Clínico')
            ->orderByDesc('fecha_solicitud');

        if ($tab === 'pendientes') {
            abort_if(! $esJefeClinIco, 403);
            $query->where('estatus', 'pendiente_jefe');
        } elseif ($tab === 'todas') {
            abort_if(! $puedeVerTodas, 403);
        } else {
            $tab = 'mias';
            $query->where('creado_por', $user->id_usuario);
        }

        $pendientesCount = $esJefeClinIco
            ? Requisicion::where('area_solicitante', 'Clínico')->where('estatus', 'pendiente_jefe')->count()
            : 0;

        $requisiciones = $query->paginate(15)->withQueryString();

        return view('modulos.cli.requisiciones.index', compact(
            'requisiciones', 'tab', 'puedeVerTodas', 'esJefeClinIco', 'pendientesCount'
        ));
    }

    public function create()
    {
        abort_if(! auth()->user()->hasPermission('clinical', 'full'), 403);

        $esJefeClinIco = $this->esJefeClinIco();
        $jefeClinIco   = Personal::jefeClinicoActivo();

        $suministros = Suministro::activos()
            ->categoriasNoMedicas()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'descripcion', 'precio_referencia']);

        $categoriasNoMedicas = Suministro::CATEGORIAS_NO_MEDICAS;

        return view('modulos.cli.requisiciones.create', compact(
            'suministros', 'esJefeClinIco', 'jefeClinIco', 'categoriasNoMedicas'
        ));
    }

    public function store(Request $request)
    {
        abort_if(! auth()->user()->hasPermission('clinical', 'full'), 403);

        $accion = $request->input('accion', 'enviar');

        $rules = [
            'justificacion'               => ['nullable', 'string'],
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
        } else {
            $rules['fecha_necesaria'] = ['nullable', 'date', 'after_or_equal:today'];
        }

        $validated = $request->validate($rules, [

            'fecha_necesaria.required'             => 'La fecha necesaria es obligatoria al enviar.',
            'fecha_necesaria.after_or_equal'       => 'La fecha necesaria no puede ser anterior a hoy.',
            'articulos.required'                   => 'Agrega al menos un artículo a la requisición.',
            'articulos.min'                        => 'Agrega al menos un artículo a la requisición.',
            'articulos.*.nombre_producto.required' => 'El nombre del artículo es obligatorio.',
            'articulos.*.cantidad.required'        => 'La cantidad es obligatoria.',
            'articulos.*.cantidad.min'             => 'La cantidad debe ser mayor a cero.',
            'articulos.*.unidad.required'          => 'La unidad de medida es obligatoria.',
        ]);

        $anio  = now()->year;
        $last  = Requisicion::where('folio_requisicion', 'like', "CLI-REQ-{$anio}-%")
            ->orderByDesc('folio_requisicion')
            ->value('folio_requisicion');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('CLI-REQ-%d-%04d', $anio, $num);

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

        if ($accion === 'borrador') {
            $estatus              = 'borrador';
            $aprobacionJefe       = false;
            $jefeAprobadoEn       = null;
        } elseif ($this->esJefeClinIco()) {
            $estatus              = 'pendiente_administracion';
            $aprobacionJefe       = true;
            $jefeAprobadoEn       = now();
        } else {
            $estatus              = 'pendiente_jefe';
            $aprobacionJefe       = false;
            $jefeAprobadoEn       = null;
        }

        $requisicion = Requisicion::create([
            'folio_requisicion'     => $folio,
            'fecha_solicitud'       => now()->toDateString(),
            'fecha_necesaria'       => $validated['fecha_necesaria'] ?? null,
            'area_solicitante'      => 'Clínico',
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

        if ($accion === 'borrador') {
            $msg = "Borrador {$folio} guardado.";
        } elseif ($estatus === 'pendiente_administracion') {
            $msg = "Requisición {$folio} enviada a Recursos Materiales.";
        } else {
            $jefe = Personal::jefeClinicoActivo();
            $msg  = "Requisición {$folio} enviada al Jefe Clínico"
                . ($jefe ? " ({$jefe->nombre} {$jefe->apellido})" : '') . " para revisión.";
        }

        return redirect()->route('CLI.Requisiciones.show', $requisicion)->with('success', $msg);
    }

    public function show(Requisicion $requisicion)
    {
        abort_if($requisicion->area_solicitante !== 'Clínico', 403);

        $user = auth()->user();
        abort_if(
            ! $this->puedeVerTodas() && $requisicion->creado_por !== $user->id_usuario,
            403
        );

        $requisicion->load([
            'articulos.suministro',
            'creadoPor.personal',
        ]);

        $esJefeClinIco = $this->esJefeClinIco();
        $esCreador     = $requisicion->creado_por === $user->id_usuario;
        $puedeAprobar  = $esJefeClinIco && $requisicion->estatus === 'pendiente_jefe';

        return view('modulos.cli.requisiciones.show', compact(
            'requisicion', 'esCreador', 'puedeAprobar', 'esJefeClinIco'
        ));
    }

    public function approve(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->esJefeClinIco(), 403);
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);
        abort_if($requisicion->area_solicitante !== 'Clínico', 403);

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
            return redirect()->route('CLI.Requisiciones.show', $requisicion)
                ->with('success', 'Requisición rechazada — todos los artículos fueron rechazados.');
        }

        return redirect()->route('CLI.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada y enviada a Recursos Materiales.");
    }

    public function reject(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->esJefeClinIco(), 403);
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);
        abort_if($requisicion->area_solicitante !== 'Clínico', 403);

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

        return redirect()->route('CLI.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} rechazada.");
    }

    public function destroy(Requisicion $requisicion)
    {
        abort_if($requisicion->area_solicitante !== 'Clínico', 403);
        abort_if($requisicion->estatus !== 'borrador', 403);
        abort_if($requisicion->creado_por !== auth()->user()->id_usuario, 403);

        $folio = $requisicion->folio_requisicion;
        $requisicion->delete();

        return redirect()->route('CLI.Requisiciones.index')
            ->with('success', "Borrador {$folio} eliminado.");
    }
}
