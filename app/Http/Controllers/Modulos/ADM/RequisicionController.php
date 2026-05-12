<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RequisicionController extends Controller
{
    // ── Roles autorizados por nivel de aprobación ─────────────────────────────
    // Fuente: rol_clave en personal (canónico) — ver config/roles.php
    private const ROLES_JEFE_AREA = [
        'jefe_clinico', 'jefe_medico', 'jefa_admisiones', 'jefa_administracion',
        'director', 'director_admin', 'admin',
    ];

    private const ROLES_ADMINISTRACION = [
        'jefa_administracion', 'encargada_materiales', 'asistente_contable',
        'director', 'director_admin', 'admin',
    ];

    private const ROLES_DIRECCION = [
        'director', 'director_admin', 'admin',
    ];

    public function index(Request $request)
    {
        $query = Requisicion::with('creadoPor')->withCount('articulos');

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        $requisiciones = $query->orderByDesc('fecha_solicitud')->paginate(20);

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
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'precio_referencia']);

        return view('modulos.adm.requisiciones.create', compact('areas', 'suministros'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_solicitante'             => 'required|string|max:100',
            'fecha_necesaria'              => 'nullable|date|after_or_equal:today',
            'justificacion'                => 'required|string',
            'articulos'                    => 'required|array|min:1',
            'articulos.*.suministro_id'    => 'required|exists:suministros,id',
            'articulos.*.descripcion'      => 'required|string|max:255',
            'articulos.*.unidad'           => 'required|string|max:50',
            'articulos.*.cantidad'         => 'required|integer|min:1',
            'articulos.*.precio_unitario'  => 'nullable|numeric|min:0',
        ], [
            'area_solicitante.required'             => 'El área solicitante es obligatoria.',
            'fecha_necesaria.after_or_equal'        => 'La fecha necesaria no puede ser anterior a hoy.',
            'justificacion.required'                => 'La justificación es obligatoria.',
            'articulos.required'                    => 'Debes agregar al menos un artículo.',
            'articulos.*.suministro_id.required'    => 'Cada artículo debe seleccionarse del catálogo de suministros.',
            'articulos.*.suministro_id.exists'      => 'El suministro seleccionado no es válido.',
            'articulos.*.descripcion.required'      => 'Cada artículo requiere descripción.',
            'articulos.*.cantidad.min'              => 'La cantidad mínima es 1.',
        ]);

        $anio = now()->year;

        DB::transaction(function () use ($validated, $request, $anio, &$requisicion) {
            $last = Requisicion::where('folio_requisicion', 'like', "REQ-{$anio}-%")
                ->lockForUpdate()
                ->orderByDesc('folio_requisicion')->value('folio_requisicion');
            $num   = $last ? ((int) substr($last, -4) + 1) : 1;
            $folio = sprintf('REQ-%d-%04d', $anio, $num);

            $consecutive = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;

            $totalEstimado = 0;
            foreach ($validated['articulos'] as $art) {
                $totalEstimado += (float) ($art['precio_unitario'] ?? 0) * (int) $art['cantidad'];
            }

            $requisicion = Requisicion::create([
                'folio_requisicion'  => $folio,
                'fecha_solicitud'    => now()->toDateString(),
                'fecha_necesaria'    => $validated['fecha_necesaria'] ?? null,
                'area_solicitante'   => $validated['area_solicitante'],
                'numero_consecutivo' => $consecutive,
                'justificacion'      => $validated['justificacion'],
                'total_estimado'     => $totalEstimado > 0 ? $totalEstimado : null,
                'estatus'            => 'pendiente_jefe',
                'creado_por'         => $request->user()->id_usuario,
            ]);

            foreach ($validated['articulos'] as $art) {
                ArticuloRequisicion::create([
                    'requisicion_id'      => $requisicion->id,
                    'suministro_id'       => $art['suministro_id'],
                    'descripcion'         => $art['descripcion'],
                    'unidad'              => $art['unidad'],
                    'cantidad_solicitada' => (int) $art['cantidad'],
                    'precio_unitario'     => isset($art['precio_unitario']) ? (float) $art['precio_unitario'] : null,
                ]);
            }
        });

        return redirect()->route('ADM.Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} enviada para aprobación.");
    }

    public function show(Requisicion $requisicion)
    {
        $requisicion->load('articulos.suministro', 'jefeArea.personal', 'administracion.personal', 'direccion.personal', 'creadoPor.personal');

        return view('modulos.adm.requisiciones.show', compact('requisicion'));
    }

    public function approve(Request $request, Requisicion $requisicion, string $nivel)
    {
        if (!$requisicion->canBeApproved($nivel)) {
            return back()->with('error', 'La requisición no está en el estado correcto para esta aprobación.');
        }

        // GATE: validar rol del usuario
        $rolClave = $request->user()->personal?->rol_clave ?? '';
        $rolesPermitidos = match ($nivel) {
            'jefe_area'      => self::ROLES_JEFE_AREA,
            'administracion' => self::ROLES_ADMINISTRACION,
            'direccion'      => self::ROLES_DIRECCION,
            default          => [],
        };

        if (!in_array($rolClave, $rolesPermitidos, true)) {
            return back()->with('error', 'No tienes permisos para aprobar este nivel.');
        }

        $now = now();
        $userId = $request->user()->id_usuario;

        $updates = match ($nivel) {
            'jefe_area' => [
                'aprobacion_jefe_area'  => true,
                'jefe_area_usuario_id'  => $userId,
                'jefe_area_aprobado_en' => $now,
                'estatus'               => 'pendiente_administracion',
            ],
            'administracion' => [
                'aprobacion_administracion'  => true,
                'administracion_usuario_id'  => $userId,
                'administracion_aprobado_en' => $now,
                'estatus'                    => 'pendiente_direccion',
            ],
            'direccion' => [
                'aprobacion_direccion'  => true,
                'direccion_usuario_id'  => $userId,
                'direccion_aprobado_en' => $now,
                'estatus'               => 'aprobada',
            ],
        };

        DB::transaction(function () use ($requisicion, $updates, $nivel, $request) {
            // Re-verificar estado dentro de la transacción para evitar race condition
            $requisicion->refresh();
            if (!$requisicion->canBeApproved($nivel)) {
                throw ValidationException::withMessages([
                    'estatus' => ['La requisición ya fue procesada por otro usuario.'],
                ]);
            }

            $requisicion->update($updates);

            // Guardar cantidades aprobadas por artículo (solo paso administracion)
            if ($nivel === 'administracion' && $request->has('cantidades')) {
                foreach ($request->input('cantidades', []) as $artId => $cant) {
                    $art = ArticuloRequisicion::where('id', $artId)
                        ->where('requisicion_id', $requisicion->id)
                        ->first();
                    if (!$art) continue;
                    $cantValidada = max(0, min((int) $cant, (int) $art->cantidad_solicitada));
                    $art->update(['cantidad_aprobada' => $cantValidada]);
                }
            }
        });

        return back()->with('success', 'Aprobación registrada correctamente.');
    }

    public function reject(Request $request, Requisicion $requisicion)
    {
        if (!in_array($requisicion->estatus, ['pendiente_jefe', 'pendiente_administracion', 'pendiente_direccion'])) {
            return back()->with('error', 'Esta requisición ya no puede ser rechazada.');
        }

        // GATE: validar rol según nivel pendiente actual
        $rolClave = $request->user()->personal?->rol_clave ?? '';
        $rolesPermitidos = match ($requisicion->estatus) {
            'pendiente_jefe'           => self::ROLES_JEFE_AREA,
            'pendiente_administracion' => self::ROLES_ADMINISTRACION,
            'pendiente_direccion'      => self::ROLES_DIRECCION,
            default                    => [],
        };

        if (!in_array($rolClave, $rolesPermitidos, true)) {
            return back()->with('error', 'No tienes permisos para rechazar en este nivel.');
        }

        $validated = $request->validate([
            'motivo_rechazo' => 'required|string|max:500',
        ], [
            'motivo_rechazo.required' => 'Debes indicar el motivo de rechazo.',
            'motivo_rechazo.max'      => 'El motivo no puede exceder 500 caracteres.',
        ]);

        $requisicion->update([
            'estatus'        => 'rechazada',
            'motivo_rechazo' => $validated['motivo_rechazo'],
        ]);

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

    public function print(Requisicion $requisicion)
    {
        $requisicion->load('articulos.suministro', 'jefeArea.personal', 'administracion.personal', 'direccion.personal', 'creadoPor.personal');

        return view('modulos.adm.requisiciones.print', compact('requisicion'));
    }
}
