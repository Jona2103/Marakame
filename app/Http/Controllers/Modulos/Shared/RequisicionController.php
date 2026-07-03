<?php

namespace App\Http\Controllers\Modulos\Shared;

use App\Http\Controllers\Controller;
use App\Models\ArticuloRequisicion;
use App\Models\Personal;
use App\Models\Requisicion;
use App\Models\Suministro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Controlador unificado de requisiciones.
 *
 * Cualquier usuario autenticado puede crear una requisición de suministros.
 * El sistema detecta su área a partir del `rol_clave` y enruta la aprobación
 * al jefe correspondiente: jefe_clinico, jefe_medico, jefa_admisiones o
 * jefa_administracion. Solo ese jefe puede aprobar/rechazar.
 */
class RequisicionController extends Controller
{
    private const ROLES_ADMINISTRACION = [
        'jefa_administracion', 'encargada_materiales', 'asistente_contable',
        'director', 'director_admin', 'admin',
    ];

    private const ROLES_DIRECCION = [
        'director', 'director_admin', 'admin',
    ];

    private const AREAS = [
        'CLI' => [
            'nombre'       => 'Clínico',
            'jefe_rol'     => 'jefe_clinico',
            'jefe_label'   => 'Jefe Clínico',
            'jefe_method'  => 'jefeClinicoActivo',
            'tipo_notif'   => 'requisicion_cli_pendiente',
            'folio_prefix' => 'CLI-REQ',
            'roles'        => [
                'jefe_clinico', 'consejero_asignado', 'coterapeuta', 'terapeuta_post',
                'encargada_familia', 'terapeuta_grupo', 'psicologo', 'psychologist',
            ],
        ],
        'MED' => [
            'nombre'       => 'Médico',
            'jefe_rol'     => 'jefe_medico',
            'jefe_label'   => 'Jefe Médico',
            'jefe_method'  => 'jefeMedicoActivo',
            'tipo_notif'   => 'requisicion_med_pendiente',
            'folio_prefix' => 'MED-REQ',
            'roles'        => [
                'jefe_medico', 'medico', 'doctor',
                'enfermero', 'nurse',
                'nutriologo', 'nutritionist',
            ],
        ],
        'ADS' => [
            'nombre'       => 'Admisiones',
            'jefe_rol'     => 'jefa_admisiones',
            'jefe_label'   => 'Jefa de Admisiones',
            'jefe_method'  => 'jefaAdmisionesActiva',
            'tipo_notif'   => 'requisicion_ads_pendiente',
            'folio_prefix' => 'ADS-REQ',
            'roles'        => [
                'jefa_admisiones', 'asesora', 'social_worker',
                'receptionist', 'recepcion', 'encargada_prevencion',
            ],
        ],
        'ADM' => [
            'nombre'       => 'Administración',
            'jefe_rol'     => 'jefa_administracion',
            'jefe_label'   => 'Jefa de Administración',
            'jefe_method'  => 'jefaAdministracionActiva',
            'tipo_notif'   => 'requisicion_admin_pendiente',
            'folio_prefix' => 'ADM-REQ',
            'roles'        => [
                'jefa_administracion', 'asistente_contable', 'encargada_rh',
                'encargada_materiales', 'asistente_direccion', 'chofer_direccion',
                'finance', 'unidad_juridica', 'legal', 'unidad_transparencia',
                'encargado_difusion', 'director', 'director_admin', 'admin',
            ],
        ],
    ];

    private function areaDelUsuario(): array
    {
        $rolClave = auth()->user()?->personal?->rol_clave;
        foreach (self::AREAS as $code => $area) {
            if (in_array($rolClave, $area['roles'], true)) {
                return ['codigo' => $code] + $area;
            }
        }
        return ['codigo' => 'ADM'] + self::AREAS['ADM'];
    }

    private function areaDeRequisicion(Requisicion $req): array
    {
        foreach (self::AREAS as $code => $area) {
            if ($area['nombre'] === $req->area_solicitante) {
                return ['codigo' => $code] + $area;
            }
        }
        return ['codigo' => 'ADM'] + self::AREAS['ADM'];
    }

    private function esJefeDeArea(array $area): bool
    {
        return auth()->user()?->personal?->rol_clave === $area['jefe_rol'];
    }

    private function esSupervisor(): bool
    {
        $rol = auth()->user()?->personal?->rol_clave;
        return in_array($rol, ['director', 'director_admin', 'admin'], true);
    }

    private function puedeAprobarAdmin(): bool
    {
        $rol = auth()->user()?->personal?->rol_clave;
        return in_array($rol, self::ROLES_ADMINISTRACION, true);
    }

    private function puedeAprobarJefaAdm(): bool
    {
        $rol = auth()->user()?->personal?->rol_clave;
        return in_array($rol, ['jefa_administracion', 'director', 'director_admin', 'admin'], true);
    }

    private function puedeAprobarDireccion(): bool
    {
        $rol = auth()->user()?->personal?->rol_clave;
        return in_array($rol, self::ROLES_DIRECCION, true);
    }

    private function recalcularTotalEstimado(Requisicion $requisicion): ?float
    {
        $total = $requisicion->articulos()
            ->where('estatus_articulo', '!=', 'rechazado')
            ->whereNotNull('precio_unitario')
            ->get()
            ->sum(fn($art) => (float) $art->precio_unitario * (int) ($art->cantidad_aprobada ?? $art->cantidad_solicitada));

        return $total > 0 ? $total : null;
    }

    public function index(Request $request)
    {
        $user           = auth()->user();
        $areaUser       = $this->areaDelUsuario();
        $esJefe         = $this->esJefeDeArea($areaUser);
        $esSuper        = $this->esSupervisor();
        $puedeAdmin     = $this->puedeAprobarAdmin();
        $puedeDireccion = $this->puedeAprobarDireccion();

        $pendientesCount = $esJefe
            ? Requisicion::where('area_solicitante', $areaUser['nombre'])
                ->where('estatus', 'pendiente_jefe')
                ->where('creado_por', '!=', $user->id_usuario)
                ->count()
            : 0;

        $pendientesAdminCount = $puedeAdmin
            ? Requisicion::where('estatus', 'pendiente_administracion')->count()
            : 0;

        $pendientesDireccionCount = $puedeDireccion
            ? Requisicion::where('estatus', 'pendiente_direccion')->count()
            : 0;

        $tab = $request->get('tab', 'mias');
        if (! $request->has('tab')) {
            if ($esJefe && $pendientesCount > 0) {
                $tab = 'pendientes';
            } elseif ($puedeDireccion && $pendientesDireccionCount > 0) {
                $tab = 'direccion';
            } elseif ($puedeAdmin && $pendientesAdminCount > 0) {
                $tab = 'admin';
            }
        }

        $query = Requisicion::with('creadoPor.personal')
            ->withCount('articulos')
            ->orderByDesc('fecha_solicitud');

        switch ($tab) {
            case 'pendientes':
                abort_if(! $esJefe, 403);
                $query->where('area_solicitante', $areaUser['nombre'])
                      ->where('estatus', 'pendiente_jefe')
                      ->where('creado_por', '!=', $user->id_usuario);
                break;
            case 'admin':
                abort_if(! $puedeAdmin, 403);
                $query->where('estatus', 'pendiente_administracion');
                break;
            case 'direccion':
                abort_if(! $puedeDireccion, 403);
                $query->where('estatus', 'pendiente_direccion');
                break;
            case 'todas':
                abort_if(! ($esSuper || $esJefe || $puedeAdmin), 403);
                if ($esSuper) {
                    // ve todo
                } elseif ($puedeAdmin) {
                    // RM / adm: ve todo lo que ya pasó el nivel de jefe
                    $query->whereNotIn('estatus', ['borrador', 'pendiente_jefe']);
                } else {
                    // jefe sin acceso admin: solo su área
                    $query->where('area_solicitante', $areaUser['nombre']);
                }
                break;
            default:
                $tab = 'mias';
                $query->where('creado_por', $user->id_usuario);
        }

        $requisiciones = $query->paginate(15)->withQueryString();

        return view('shared.requisiciones.index', compact(
            'requisiciones', 'tab', 'areaUser', 'esJefe', 'esSuper',
            'puedeAdmin', 'puedeDireccion',
            'pendientesCount', 'pendientesAdminCount', 'pendientesDireccionCount'
        ));
    }

    public function create()
    {
        $areaUser = $this->areaDelUsuario();
        $jefe     = call_user_func([Personal::class, $areaUser['jefe_method']]);

        $suministros = Suministro::activos()
            ->categoriasNoMedicas()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get(['id', 'clave', 'nombre', 'categoria', 'unidad', 'descripcion', 'precio_referencia']);

        $esJefe              = $this->esJefeDeArea($areaUser);
        $categoriasNoMedicas = Suministro::CATEGORIAS_NO_MEDICAS;

        return view('shared.requisiciones.create', compact(
            'suministros', 'areaUser', 'esJefe', 'jefe', 'categoriasNoMedicas'
        ));
    }

    public function store(Request $request)
    {
        $user     = auth()->user();
        $areaUser = $this->areaDelUsuario();
        $esJefe   = $this->esJefeDeArea($areaUser);
        $accion   = $request->input('accion', 'enviar');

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
        $rules['fecha_necesaria'] = $accion === 'enviar'
            ? ['required', 'date', 'after_or_equal:today']
            : ['nullable', 'date', 'after_or_equal:today'];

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

        $anio = now()->year;
        $last = Requisicion::where('folio_requisicion', 'like', "{$areaUser['folio_prefix']}-{$anio}-%")
            ->orderByDesc('folio_requisicion')
            ->value('folio_requisicion');
        $num   = $last ? ((int) substr($last, -4) + 1) : 1;
        $folio = sprintf('%s-%d-%04d', $areaUser['folio_prefix'], $anio, $num);

        $consecutivo = Requisicion::whereYear('fecha_solicitud', now()->year)->count() + 1;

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
            $estatus        = 'borrador';
            $aprobacionJefe = false;
            $jefeAprobadoEn = null;
        } elseif ($esJefe || $this->esSupervisor()) {
            $estatus        = 'pendiente_administracion';
            $aprobacionJefe = true;
            $jefeAprobadoEn = now();
        } else {
            $jefe = call_user_func([Personal::class, $areaUser['jefe_method']]);
            if (! $jefe) {
                return back()
                    ->withErrors(['_jefe' => "No hay {$areaUser['jefe_label']} asignado. Guarda como borrador y solicita a Dirección que asigne uno."])
                    ->withInput();
            }
            $estatus        = 'pendiente_jefe';
            $aprobacionJefe = false;
            $jefeAprobadoEn = null;
        }

        $requisicion = Requisicion::create([
            'folio_requisicion'     => $folio,
            'fecha_solicitud'       => now()->toDateString(),
            'fecha_necesaria'       => $validated['fecha_necesaria'] ?? null,
            'area_solicitante'      => $areaUser['nombre'],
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
                'tipo'           => $areaUser['tipo_notif'],
                'titulo'         => "Requisición de {$areaUser['nombre']} pendiente de aprobación",
                'descripcion'    => $desc,
                'para_rol'       => $areaUser['jefe_rol'],
                'solicitado_por' => $user->id_usuario,
                'referencia_id'  => $requisicion->id,
                'estatus'        => 'pendiente',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        $msg = match ($estatus) {
            'borrador'                 => "Borrador {$folio} guardado.",
            'pendiente_administracion' => "Requisición {$folio} enviada a Recursos Materiales.",
            'pendiente_jefe'           => "Requisición {$folio} enviada al {$areaUser['jefe_label']} para su revisión.",
            default                    => "Requisición {$folio} creada.",
        };

        return redirect()->route('Requisiciones.show', $requisicion)->with('success', $msg);
    }

    public function show(Requisicion $requisicion)
    {
        $user           = auth()->user();
        $areaReq        = $this->areaDeRequisicion($requisicion);
        $esJefe         = $this->esJefeDeArea($areaReq);
        $esSuper        = $this->esSupervisor();
        $puedeAdmin     = $this->puedeAprobarAdmin();
        $puedeJefaAdm   = $this->puedeAprobarJefaAdm();
        $puedeDireccion = $this->puedeAprobarDireccion();
        $esCreador      = $requisicion->creado_por === $user->id_usuario;

        abort_if(! ($esCreador || $esJefe || $esSuper || $puedeAdmin || $puedeJefaAdm || $puedeDireccion), 403);

        $requisicion->load([
            'articulos.suministro',
            'creadoPor.personal',
        ]);

        $puedeAprobar          = $esJefe && $requisicion->estatus === 'pendiente_jefe';
        $puedeAprobarAdmin     = $puedeAdmin && $requisicion->estatus === 'pendiente_administracion';
        $puedeAprobarJefaAdm   = $puedeJefaAdm && $requisicion->estatus === 'pendiente_jefa_adm';
        $puedeAprobarDireccion = $puedeDireccion && $requisicion->estatus === 'pendiente_direccion';

        return view('shared.requisiciones.show', compact(
            'requisicion', 'areaReq', 'esCreador', 'esJefe',
            'puedeAprobar', 'puedeAprobarAdmin', 'puedeAprobarJefaAdm', 'puedeAprobarDireccion'
        ));
    }

    public function approve(Request $request, Requisicion $requisicion)
    {
        $areaReq = $this->areaDeRequisicion($requisicion);
        abort_if(! $this->esJefeDeArea($areaReq), 403);
        abort_if($requisicion->estatus !== 'pendiente_jefe', 422);

        $request->validate([
            'cantidades'           => ['nullable', 'array'],
            'cantidades.*'         => ['nullable', 'integer', 'min:0'],
            'rechazar_articulos'   => ['nullable', 'array'],
            'rechazar_articulos.*' => ['integer', 'exists:articulos_requisicion,id'],
        ]);

        $userId       = auth()->user()->id_usuario;
        $rechazarIds  = $request->input('rechazar_articulos', []);
        $cantidades   = $request->input('cantidades', []);

        DB::transaction(function () use ($requisicion, $rechazarIds, $cantidades, $userId) {
            // Reject specific rows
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

            // Adjust quantities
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

            // Approve remaining pending items
            $requisicion->articulos()
                ->where('estatus_articulo', 'pendiente')
                ->each(function ($art) {
                    $art->update([
                        'cantidad_aprobada_jefe' => $art->cantidad_solicitada,
                        'cantidad_aprobada'      => $art->cantidad_solicitada,
                        'estatus_articulo'       => 'aprobado',
                    ]);
                });

            // Check if all articles rejected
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
                'jefe_area_usuario_id'  => $userId,
                'estatus'               => 'pendiente_administracion',
                'total_estimado'        => $this->recalcularTotalEstimado($requisicion),
            ]);
        });

        $requisicion->refresh();
        if ($requisicion->estatus === 'rechazada') {
            return redirect()->route('Requisiciones.show', $requisicion)
                ->with('success', 'Requisición rechazada — todos los artículos fueron rechazados.');
        }

        return redirect()->route('Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada y enviada a Recursos Materiales.");
    }

    public function reject(Request $request, Requisicion $requisicion)
    {
        $rol = auth()->user()?->personal?->rol_clave;
        $rolesPermitidos = match ($requisicion->estatus) {
            'pendiente_jefe'           => [$this->areaDeRequisicion($requisicion)['jefe_rol']],
            'pendiente_administracion' => self::ROLES_ADMINISTRACION,
            'pendiente_jefa_adm'       => ['jefa_administracion', 'director', 'director_admin', 'admin'],
            'pendiente_direccion'      => self::ROLES_DIRECCION,
            default                    => [],
        };

        abort_if(! in_array($rol, $rolesPermitidos, true), 403);
        abort_if(! in_array($requisicion->estatus, ['pendiente_jefe','pendiente_administracion','pendiente_jefa_adm','pendiente_direccion'], true), 422);

        $request->validate([
            'motivo_rechazo' => ['required', 'string', 'min:15', 'max:500'],
        ], [
            'motivo_rechazo.required' => 'El motivo de rechazo es obligatorio.',
            'motivo_rechazo.min'      => 'El motivo debe tener al menos 15 caracteres.',
        ]);

        $nivelRechazo = Requisicion::ESTATUS_A_NIVEL_RECHAZO[$requisicion->estatus] ?? null;

        $requisicion->update([
            'estatus'            => 'rechazada',
            'motivo_rechazo'     => $request->input('motivo_rechazo'),
            'rechazada_en_nivel' => $nivelRechazo,
        ]);

        return redirect()->route('Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} rechazada.");
    }

    public function approveAdmin(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->puedeAprobarAdmin(), 403);
        abort_if($requisicion->estatus !== 'pendiente_administracion', 422);

        $request->validate([
            'cantidades'           => ['nullable', 'array'],
            'cantidades.*'         => ['nullable', 'integer', 'min:0'],
            'rechazar_articulos'   => ['nullable', 'array'],
            'rechazar_articulos.*' => ['integer', 'exists:articulos_requisicion,id'],
        ]);

        $userId       = auth()->user()->id_usuario;
        $rechazarIds  = $request->input('rechazar_articulos', []);
        $cantidades   = $request->input('cantidades', []);

        DB::transaction(function () use ($requisicion, $rechazarIds, $cantidades, $userId) {
            if (!empty($rechazarIds)) {
                ArticuloRequisicion::where('requisicion_id', $requisicion->id)
                    ->whereIn('id', $rechazarIds)
                    ->where('estatus_articulo', '!=', 'rechazado')
                    ->update([
                        'estatus_articulo'   => 'rechazado',
                        'rechazado_en_nivel' => 'recursos_materiales',
                        'rechazado_por'      => $userId,
                    ]);
            }

            foreach ($cantidades as $artId => $cant) {
                $art = ArticuloRequisicion::where('id', $artId)
                    ->where('requisicion_id', $requisicion->id)
                    ->where('estatus_articulo', '!=', 'rechazado')
                    ->first();
                if (!$art) continue;

                $maxAllowed   = $art->cantidadEfectiva('recursos_materiales');
                $cantValidada = max(0, min((int) $cant, $maxAllowed));
                if ($cantValidada === 0) {
                    $art->update([
                        'estatus_articulo'   => 'rechazado',
                        'rechazado_en_nivel' => 'recursos_materiales',
                        'rechazado_por'      => $userId,
                    ]);
                    continue;
                }
                $art->update([
                    'cantidad_aprobada_rm' => $cantValidada,
                    'cantidad_aprobada'    => $cantValidada,
                    'estatus_articulo'     => 'aprobado',
                ]);
            }

            $requisicion->articulos()
                ->where('estatus_articulo', '!=', 'rechazado')
                ->whereNull('cantidad_aprobada_rm')
                ->each(function ($art) {
                    $maxQty = $art->cantidadEfectiva('recursos_materiales');
                    $art->update([
                        'cantidad_aprobada_rm' => $maxQty,
                        'cantidad_aprobada'    => $maxQty,
                    ]);
                });

            $activeCount = $requisicion->articulos()->where('estatus_articulo', '!=', 'rechazado')->count();
            if ($activeCount === 0) {
                $requisicion->update([
                    'estatus'            => 'rechazada',
                    'motivo_rechazo'     => 'Todos los artículos fueron rechazados.',
                    'rechazada_en_nivel' => 'recursos_materiales',
                ]);
                return;
            }

            $requisicion->update([
                'aprobacion_administracion'  => true,
                'administracion_usuario_id'  => $userId,
                'administracion_aprobado_en' => now(),
                'estatus'                    => 'pendiente_jefa_adm',
                'total_estimado'             => $this->recalcularTotalEstimado($requisicion),
            ]);
        });

        $requisicion->refresh();
        if ($requisicion->estatus === 'rechazada') {
            return redirect()->route('Requisiciones.show', $requisicion)
                ->with('success', 'Requisición rechazada — todos los artículos fueron rechazados.');
        }

        return redirect()->route('Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada por Recursos Materiales. Pendiente de Administración.");
    }

    public function approveJefaAdm(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->puedeAprobarJefaAdm(), 403);
        abort_if($requisicion->estatus !== 'pendiente_jefa_adm', 422);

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
                        'rechazado_en_nivel' => 'administracion',
                        'rechazado_por'      => $userId,
                    ]);
            }

            foreach ($cantidades as $artId => $cant) {
                $art = ArticuloRequisicion::where('id', $artId)
                    ->where('requisicion_id', $requisicion->id)
                    ->where('estatus_articulo', '!=', 'rechazado')
                    ->first();
                if (!$art) continue;

                $maxAllowed   = $art->cantidadEfectiva('administracion');
                $cantValidada = max(0, min((int) $cant, $maxAllowed));
                if ($cantValidada === 0) {
                    $art->update([
                        'estatus_articulo'   => 'rechazado',
                        'rechazado_en_nivel' => 'administracion',
                        'rechazado_por'      => $userId,
                    ]);
                    continue;
                }
                $art->update([
                    'cantidad_aprobada_adm' => $cantValidada,
                    'cantidad_aprobada'     => $cantValidada,
                    'estatus_articulo'      => 'aprobado',
                ]);
            }

            $requisicion->articulos()
                ->where('estatus_articulo', '!=', 'rechazado')
                ->whereNull('cantidad_aprobada_adm')
                ->each(function ($art) {
                    $maxQty = $art->cantidadEfectiva('administracion');
                    $art->update([
                        'cantidad_aprobada_adm' => $maxQty,
                        'cantidad_aprobada'     => $maxQty,
                    ]);
                });

            $activeCount = $requisicion->articulos()->where('estatus_articulo', '!=', 'rechazado')->count();
            if ($activeCount === 0) {
                $requisicion->update([
                    'estatus'            => 'rechazada',
                    'motivo_rechazo'     => 'Todos los artículos fueron rechazados.',
                    'rechazada_en_nivel' => 'administracion',
                ]);
                return;
            }

            $requisicion->update([
                'aprobacion_jefa_adm'  => true,
                'jefa_adm_usuario_id'  => $userId,
                'jefa_adm_aprobado_en' => now(),
                'estatus'              => 'pendiente_direccion',
                'total_estimado'       => $this->recalcularTotalEstimado($requisicion),
            ]);
        });

        $requisicion->refresh();
        if ($requisicion->estatus === 'rechazada') {
            return redirect()->route('Requisiciones.show', $requisicion)
                ->with('success', 'Requisición rechazada — todos los artículos fueron rechazados.');
        }

        return redirect()->route('Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada por Administración. Pendiente de Dirección.");
    }

    public function approveDireccion(Request $request, Requisicion $requisicion)
    {
        abort_if(! $this->puedeAprobarDireccion(), 403);
        abort_if($requisicion->estatus !== 'pendiente_direccion', 422);

        $request->validate([
            'cantidades'           => ['nullable', 'array'],
            'cantidades.*'         => ['nullable', 'integer', 'min:0'],
            'rechazar_articulos'   => ['nullable', 'array'],
            'rechazar_articulos.*' => ['integer', 'exists:articulos_requisicion,id'],
        ]);

        $userId       = auth()->user()->id_usuario;
        $rechazarIds  = $request->input('rechazar_articulos', []);
        $cantidades   = $request->input('cantidades', []);

        DB::transaction(function () use ($requisicion, $rechazarIds, $cantidades, $userId) {
            if (!empty($rechazarIds)) {
                ArticuloRequisicion::where('requisicion_id', $requisicion->id)
                    ->whereIn('id', $rechazarIds)
                    ->where('estatus_articulo', '!=', 'rechazado')
                    ->update([
                        'estatus_articulo'   => 'rechazado',
                        'rechazado_en_nivel' => 'direccion',
                        'rechazado_por'      => $userId,
                    ]);
            }

            foreach ($cantidades as $artId => $cant) {
                $art = ArticuloRequisicion::where('id', $artId)
                    ->where('requisicion_id', $requisicion->id)
                    ->where('estatus_articulo', '!=', 'rechazado')
                    ->first();
                if (!$art) continue;

                $maxAllowed   = $art->cantidadEfectiva('direccion');
                $cantValidada = max(0, min((int) $cant, $maxAllowed));
                if ($cantValidada === 0) {
                    $art->update([
                        'estatus_articulo'   => 'rechazado',
                        'rechazado_en_nivel' => 'direccion',
                        'rechazado_por'      => $userId,
                    ]);
                    continue;
                }
                $art->update([
                    'cantidad_aprobada_dir' => $cantValidada,
                    'cantidad_aprobada'     => $cantValidada,
                    'estatus_articulo'      => 'aprobado',
                ]);
            }

            $requisicion->articulos()
                ->where('estatus_articulo', '!=', 'rechazado')
                ->whereNull('cantidad_aprobada_dir')
                ->each(function ($art) {
                    $maxQty = $art->cantidadEfectiva('direccion');
                    $art->update([
                        'cantidad_aprobada_dir' => $maxQty,
                        'cantidad_aprobada'     => $maxQty,
                    ]);
                });

            $activeCount = $requisicion->articulos()->where('estatus_articulo', '!=', 'rechazado')->count();
            if ($activeCount === 0) {
                $requisicion->update([
                    'estatus'            => 'rechazada',
                    'motivo_rechazo'     => 'Todos los artículos fueron rechazados.',
                    'rechazada_en_nivel' => 'direccion',
                ]);
                return;
            }

            $requisicion->update([
                'aprobacion_direccion'  => true,
                'direccion_usuario_id'  => $userId,
                'direccion_aprobado_en' => now(),
                'estatus'               => 'aprobada',
                'total_estimado'        => $this->recalcularTotalEstimado($requisicion),
            ]);
        });

        $requisicion->refresh();
        if ($requisicion->estatus === 'rechazada') {
            return redirect()->route('Requisiciones.show', $requisicion)
                ->with('success', 'Requisición rechazada — todos los artículos fueron rechazados.');
        }

        return redirect()->route('Requisiciones.show', $requisicion)
            ->with('success', "Requisición {$requisicion->folio_requisicion} aprobada por Dirección.");
    }

    public function destroy(Requisicion $requisicion)
    {
        abort_if($requisicion->estatus !== 'borrador', 422);
        abort_if($requisicion->creado_por !== auth()->user()->id_usuario, 403);

        $folio = $requisicion->folio_requisicion;
        $requisicion->delete();

        return redirect()->route('Requisiciones.index')
            ->with('success', "Borrador {$folio} eliminado.");
    }

    public function print(Requisicion $requisicion)
    {
        abort_if($requisicion->estatus !== 'aprobada', 403, 'El PDF solo está disponible cuando la requisición ha sido aprobada por todos los niveles.');

        $requisicion->load(
            'articulos.suministro',
            'jefeArea.personal',
            'administracion.personal',
            'jefaAdm.personal',
            'direccion.personal',
            'creadoPor.personal'
        );

        return view('shared.requisiciones.print', compact('requisicion'));
    }

    public function quickStoreSuministro(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre'            => ['required', 'string', 'max:255'],
            'descripcion'       => ['nullable', 'string', 'max:1000'],
            'categoria'         => ['required', 'string', 'in:' . implode(',', Suministro::CATEGORIAS_NO_MEDICAS)],
            'unidad'            => ['required', 'string', 'max:50'],
            'precio_referencia' => ['nullable', 'numeric', 'min:0'],
        ], [
            'nombre.required'    => 'El nombre del artículo es obligatorio.',
            'categoria.required' => 'Selecciona una categoría.',
            'categoria.in'       => 'La categoría no es válida para este departamento.',
            'unidad.required'    => 'La unidad de medida es obligatoria.',
        ]);

        $suministro = Suministro::create([
            'clave'             => Suministro::generarClave($validated['categoria']),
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
