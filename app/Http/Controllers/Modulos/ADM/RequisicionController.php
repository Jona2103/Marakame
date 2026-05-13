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

    // Recursos Materiales / Financieros: revisa cantidades, solicita cotizaciones
    private const ROLES_MATERIALES = [
        'encargada_materiales', 'asistente_contable', 'finance',
        'director', 'director_admin', 'admin',
    ];

    // Jefa de Administración: revisión gerencial antes de Dirección
    private const ROLES_JEFA_ADM = [
        'jefa_administracion',
        'director', 'director_admin', 'admin',
    ];

    private const ROLES_DIRECCION = [
        'director', 'director_admin', 'admin',
    ];

    public function index(Request $request)
    {
        $query = Requisicion::with('creadoPor')->withCount('articulos');

        $estatus = $request->input('estatus');
        $pendientesEstatuses = ['pendiente_jefe', 'pendiente_administracion', 'pendiente_jefa_adm', 'pendiente_direccion'];

        if ($estatus === 'pendiente') {
            $query->whereIn('estatus', $pendientesEstatuses);
        } elseif ($estatus) {
            $query->where('estatus', $estatus);
        }

        $requisiciones = $query->orderByDesc('fecha_solicitud')->paginate(20);

        $pendientes = Requisicion::whereIn('estatus', $pendientesEstatuses)->count();
        $aprobadas  = Requisicion::where('estatus', 'aprobada')->count();
        $rechazadas = Requisicion::where('estatus', 'rechazada')->count();
        $total      = Requisicion::count();

        $rolClave = $request->user()->personal?->rol_clave ?? '';
        $miPendienteEstatus = match(true) {
            in_array($rolClave, ['jefe_clinico', 'jefe_medico', 'jefa_admisiones'], true)           => 'pendiente_jefe',
            $rolClave === 'jefa_administracion'                                                       => 'pendiente_jefa_adm',
            in_array($rolClave, ['encargada_materiales', 'asistente_contable', 'finance'], true)     => 'pendiente_administracion',
            default                                                                                   => 'pendiente',
        };

        return view('modulos.adm.requisiciones.index', compact(
            'requisiciones', 'pendientes', 'aprobadas', 'rechazadas', 'total', 'miPendienteEstatus'
        ));
    }

    public function create()
    {
        $areas = ['Almacén', 'Clínico', 'Médico', 'Admisiones', 'Administración', 'Dirección'];

        $suministros = Suministro::activos()
            ->categoriasNoMedicas()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'descripcion', 'precio_referencia']);

        $categoriasAdm = array_values(array_diff(Suministro::CATEGORIAS, Suministro::CATEGORIAS_MEDICAS));

        return view('modulos.adm.requisiciones.create', compact('areas', 'suministros', 'categoriasAdm'));
    }

    public function store(Request $request)
    {
        $accion = $request->input('accion', 'enviar');

        $rules = [
            'area_solicitante'             => ['required', 'string', 'max:100'],
            'fecha_necesaria'              => ['nullable', 'date'],
            'justificacion'                => ['nullable', 'string'],
            'articulos'                    => ['required', 'array', 'min:1'],
            'articulos.*.nombre_producto'  => ['required', 'string', 'max:200'],
            'articulos.*.unidad'           => ['required', 'string', 'max:50'],
            'articulos.*.descripcion'      => ['nullable', 'string', 'max:255'],
            'articulos.*.cantidad'         => ['required', 'integer', 'min:1'],
            'articulos.*.suministro_id'    => ['nullable', 'exists:suministros,id'],
            'articulos.*.precio_unitario'  => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
        ];

        if ($accion === 'enviar') {
            $rules['fecha_necesaria'] = ['required', 'date', 'after_or_equal:today'];
        }

        $validated = $request->validate($rules, [
            'area_solicitante.required'              => 'El área solicitante es obligatoria.',
            'fecha_necesaria.required'               => 'La fecha necesaria es obligatoria para enviar la requisición.',
            'fecha_necesaria.after_or_equal'         => 'La fecha necesaria no puede ser anterior a hoy.',

            'articulos.required'                     => 'Debes agregar al menos un artículo.',
            'articulos.*.nombre_producto.required'   => 'El nombre del artículo es obligatorio.',
            'articulos.*.unidad.required'            => 'La unidad de medida es obligatoria.',
            'articulos.*.cantidad.min'               => 'La cantidad mínima es 1.',
        ]);

        $anio    = now()->year;
        $estatus = $accion === 'borrador' ? 'borrador' : 'pendiente_jefe';

        DB::transaction(function () use ($validated, $request, $anio, $estatus, &$requisicion) {
            $last = Requisicion::where('folio_requisicion', 'like', "REQ-{$anio}-%")
                ->lockForUpdate()
                ->orderByDesc('folio_requisicion')->value('folio_requisicion');
            $num   = $last ? ((int) substr($last, -4) + 1) : 1;
            $folio = sprintf('REQ-%d-%04d', $anio, $num);

            $consecutive = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;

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

            $requisicion = Requisicion::create([
                'folio_requisicion'  => $folio,
                'fecha_solicitud'    => now()->toDateString(),
                'fecha_necesaria'    => $validated['fecha_necesaria'] ?? null,
                'area_solicitante'   => $validated['area_solicitante'],
                'numero_consecutivo' => $consecutive,
                'justificacion'      => $validated['justificacion'],
                'total_estimado'     => $totalEstimado,
                'estatus'            => $estatus,
                'creado_por'         => $request->user()->id_usuario,
            ]);

            foreach ($validated['articulos'] as $art) {
                ArticuloRequisicion::create([
                    'requisicion_id'      => $requisicion->id,
                    'suministro_id'       => $art['suministro_id'] ?: null,
                    'nombre_producto'     => $art['nombre_producto'],
                    'descripcion'         => $art['descripcion'] ?? null,
                    'unidad'              => $art['unidad'],
                    'cantidad_solicitada' => (int) $art['cantidad'],
                    'precio_unitario'     => isset($art['precio_unitario']) ? (float) $art['precio_unitario'] : null,
                ]);
            }
        });

        $mensaje = $estatus === 'borrador'
            ? "Borrador {$requisicion->folio_requisicion} guardado."
            : "Requisición {$requisicion->folio_requisicion} enviada para aprobación.";

        return redirect()->route('ADM.Requisiciones.show', $requisicion)
            ->with('success', $mensaje);
    }

    public function show(Requisicion $requisicion)
    {
        $requisicion->load(
            'articulos.suministro',
            'jefeArea.personal',
            'administracion.personal',
            'jefaAdm.personal',
            'direccion.personal',
            'creadoPor.personal'
        );

        return view('modulos.adm.requisiciones.show', compact('requisicion'));
    }

    public function approve(Request $request, Requisicion $requisicion, string $nivel)
    {
        if (!$requisicion->canBeApproved($nivel)) {
            return back()->with('error', 'La requisición no está en el estado correcto para esta aprobación.');
        }

        $rolClave        = $request->user()->personal?->rol_clave ?? '';
        $rolesPermitidos = match ($nivel) {
            'jefe_area'      => self::ROLES_JEFE_AREA,
            'administracion' => self::ROLES_MATERIALES,
            'jefa_adm'       => self::ROLES_JEFA_ADM,
            'direccion'      => self::ROLES_DIRECCION,
            default          => [],
        };

        if (!in_array($rolClave, $rolesPermitidos, true)) {
            return back()->with('error', 'No tienes permisos para aprobar este nivel.');
        }

        $now    = now();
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
                'estatus'                    => 'pendiente_jefa_adm',
            ],
            'jefa_adm' => [
                'aprobacion_jefa_adm'  => true,
                'jefa_adm_usuario_id'  => $userId,
                'jefa_adm_aprobado_en' => $now,
                'estatus'              => 'pendiente_direccion',
            ],
            'direccion' => [
                'aprobacion_direccion'  => true,
                'direccion_usuario_id'  => $userId,
                'direccion_aprobado_en' => $now,
                'estatus'               => 'aprobada',
            ],
        };

        DB::transaction(function () use ($requisicion, $updates, $nivel, $request) {
            $requisicion->refresh();
            if (!$requisicion->canBeApproved($nivel)) {
                throw ValidationException::withMessages([
                    'estatus' => ['La requisición ya fue procesada por otro usuario.'],
                ]);
            }

            $requisicion->update($updates);

            // Recursos Materiales ajusta cantidades aprobadas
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

        $mensajes = [
            'jefe_area'      => 'Aprobado como Jefe de Área. Pasa a revisión de Recursos Materiales.',
            'administracion' => 'Revisión de Recursos Materiales completada. Pasa a la Jefa de Administración.',
            'jefa_adm'       => 'Aprobado por Jefa de Administración. Pasa a autorización de Dirección.',
            'direccion'      => "Requisición {$requisicion->folio_requisicion} autorizada por Dirección.",
        ];

        return back()->with('success', $mensajes[$nivel] ?? 'Aprobación registrada.');
    }

    public function reject(Request $request, Requisicion $requisicion)
    {
        $pendientesValidos = [
            'pendiente_jefe', 'pendiente_administracion',
            'pendiente_jefa_adm', 'pendiente_direccion',
        ];

        if (!in_array($requisicion->estatus, $pendientesValidos)) {
            return back()->with('error', 'Esta requisición ya no puede ser rechazada.');
        }

        $rolClave        = $request->user()->personal?->rol_clave ?? '';
        $rolesPermitidos = match ($requisicion->estatus) {
            'pendiente_jefe'           => self::ROLES_JEFE_AREA,
            'pendiente_administracion' => self::ROLES_MATERIALES,
            'pendiente_jefa_adm'       => self::ROLES_JEFA_ADM,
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
        $requisicion->load('articulos.suministro', 'jefeArea.personal', 'administracion.personal', 'jefaAdm.personal', 'direccion.personal', 'creadoPor.personal');

        return view('modulos.adm.requisiciones.print', compact('requisicion'));
    }
}
