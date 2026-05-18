<?php

namespace App\Http\Controllers\Modulos\Shared;

use App\Http\Controllers\Controller;
use App\Models\Incidencia;
use App\Models\Personal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador compartido para que cada Jefe de Área (Clínico, Médico, Admisiones)
 * pueda registrar incidencias (retardos, faltas justificadas/injustificadas,
 * ausencias temporales) del personal de su propia área.
 *
 * El módulo activo se infiere desde el prefijo de la ruta (CLI/MED/ADS) y
 * limita el alcance al `id_area` correspondiente del jefe autenticado.
 * Las incidencias se almacenan en la tabla compartida `incidencias`, por
 * lo que la encargada de RH (ADM) las ve también en su listado global.
 */
class JefeIncidenciaController extends Controller
{
    /**
     * Mapeo Departamento → roles_jefe (quién puede gestionar) + roles_personal
     * (a quiénes puede registrar incidencias). Basado en config/roles.php y el
     * organigrama del instituto.
     */
    /**
     * Mapeo Departamento → roles_jefe / roles_personal / puestos_personal.
     *
     * - roles_jefe:      rol_clave que tiene permiso para gestionar incidencias.
     * - roles_personal:  rol_clave del personal subordinado del área.
     * - puestos_personal: valores legacy del campo `puesto` (ej. "trabajador_social",
     *                    "recepcionista") que también pertenecen al área.
     *
     * Se combinan rol_clave + puesto porque algunos registros tienen el rol nuevo
     * y otros conservan el `puesto` español original — ambos se reconocen.
     */
    private const MODULOS = [
        'CLI' => [
            'titulo'           => 'Departamento Clínico',
            'roles_jefe'       => ['jefe_clinico'],
            'roles_personal'   => [
                'consejero_asignado', 'coterapeuta', 'terapeuta_post',
                'encargada_familia', 'terapeuta_grupo',
                'psicologo', 'psychologist',
            ],
            'puestos_personal' => ['psicologo', 'psicóloga', 'psychologist'],
        ],
        'MED' => [
            'titulo'           => 'Departamento Médico',
            'roles_jefe'       => ['jefe_medico'],
            'roles_personal'   => [
                'medico', 'doctor',
                'enfermero', 'nurse',
                'nutriologo', 'nutritionist',
            ],
            'puestos_personal' => ['medico', 'doctor', 'enfermero', 'enfermera', 'nurse', 'nutriologo', 'nutritionist'],
        ],
        'ADS' => [
            'titulo'           => 'Departamento Admisiones',
            'roles_jefe'       => ['jefa_admisiones'],
            'roles_personal'   => [
                'asesora', 'social_worker',
                'receptionist', 'recepcion',
                'encargada_prevencion',
            ],
            'puestos_personal' => ['asesora', 'trabajador_social', 'social_worker', 'recepcionista', 'recepcion', 'receptionist'],
        ],
    ];

    public function index(Request $request)
    {
        [$modulo, $rolesPersonal, $puestosPersonal] = $this->contexto();

        $empleados = $this->empleadosDelArea($rolesPersonal, $puestosPersonal);
        $idsEmpleados = $empleados->pluck('id');

        $query = Incidencia::with(['personal', 'registradoPor.personal'])
            ->whereIn('personal_id', $idsEmpleados);

        if ($personal_id = $request->input('personal_id')) {
            $query->where('personal_id', $personal_id);
        }
        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }
        if ($fecha_desde = $request->input('fecha_desde')) {
            $query->where('fecha', '>=', $fecha_desde);
        }
        if ($fecha_hasta = $request->input('fecha_hasta')) {
            $query->where('fecha', '<=', $fecha_hasta);
        }

        $incidencias = $query->orderBy('fecha', 'desc')->paginate(20)->withQueryString();

        $base = Incidencia::whereIn('personal_id', $idsEmpleados);
        $total                = (clone $base)->count();
        $retardos             = (clone $base)->where('tipo', 'retardo')->count();
        $faltasJustificadas   = (clone $base)->where('tipo', 'falta_justificada')->count();
        $faltasInjustificadas = (clone $base)->where('tipo', 'falta_injustificada')->count();

        return view('shared.incidencias.index', [
            'incidencias'          => $incidencias,
            'empleados'            => $empleados,
            'total'                => $total,
            'retardos'             => $retardos,
            'faltasJustificadas'   => $faltasJustificadas,
            'faltasInjustificadas' => $faltasInjustificadas,
            'routePrefix'          => $modulo . '.Incidencias',
            'tituloArea'           => self::MODULOS[$modulo]['titulo'],
        ]);
    }

    public function create()
    {
        [$modulo, $rolesPersonal, $puestosPersonal] = $this->contexto();

        $empleados = $this->empleadosDelArea($rolesPersonal, $puestosPersonal);

        return view('shared.incidencias.create', [
            'empleados'   => $empleados,
            'routePrefix' => $modulo . '.Incidencias',
            'tituloArea'  => self::MODULOS[$modulo]['titulo'],
        ]);
    }

    public function store(Request $request)
    {
        [$modulo, $rolesPersonal, $puestosPersonal] = $this->contexto();

        $validated = $request->validate([
            'personal_id' => 'required|exists:personal,id',
            'tipo'        => 'required|in:retardo,falta_justificada,falta_injustificada,ausencia_temporal',
            'fecha'       => 'required|date|before_or_equal:today',
            'descripcion' => 'nullable|string|max:500',
        ]);

        $empleado = Personal::find($validated['personal_id']);
        if (! $empleado || ! $this->perteneceAlArea($empleado, $rolesPersonal, $puestosPersonal)) {
            return back()->withInput()
                ->with('error', 'Solo puedes registrar incidencias del personal de tu área.');
        }

        $validated['registrado_por'] = Auth::user()->id_usuario;

        if ($request->boolean('justificada')) {
            $miPersonalId = Auth::user()->personal?->id;
            if ($miPersonalId && $miPersonalId === (int) $validated['personal_id']) {
                return back()->withInput()->with('error', 'No puedes justificar tu propia incidencia.');
            }
            $validated['justificada']     = true;
            $validated['justificada_en']  = now();
            $validated['justificada_por'] = Auth::user()->id_usuario;
        }

        Incidencia::create($validated);

        return redirect()->route($modulo . '.Incidencias.index')
            ->with('success', 'Incidencia registrada correctamente.');
    }

    public function show(Incidencia $incidencia)
    {
        [$modulo, $rolesPersonal, $puestosPersonal] = $this->contexto();

        $incidencia->load(['personal', 'registradoPor']);

        if (! $this->perteneceAlArea($incidencia->personal, $rolesPersonal, $puestosPersonal)) {
            return redirect()->route($modulo . '.Incidencias.index')
                ->with('error', 'No tienes acceso a esa incidencia.');
        }

        return view('shared.incidencias.show', [
            'incidencia'  => $incidencia,
            'routePrefix' => $modulo . '.Incidencias',
            'tituloArea'  => self::MODULOS[$modulo]['titulo'],
        ]);
    }

    public function destroy(Incidencia $incidencia)
    {
        [$modulo, $rolesPersonal, $puestosPersonal] = $this->contexto();

        if (! $this->perteneceAlArea($incidencia->personal, $rolesPersonal, $puestosPersonal)) {
            return redirect()->route($modulo . '.Incidencias.index')
                ->with('error', 'No tienes acceso a esa incidencia.');
        }

        $incidencia->delete();

        return redirect()->route($modulo . '.Incidencias.index')
            ->with('success', 'Incidencia eliminada.');
    }

    /**
     * Alterna el estado de justificación. Cada jefe puede aprobar la justificación
     * de las incidencias del personal de su propia área.
     */
    public function justificar(Incidencia $incidencia)
    {
        [$modulo, $rolesPersonal, $puestosPersonal] = $this->contexto();

        if (! $this->perteneceAlArea($incidencia->personal, $rolesPersonal, $puestosPersonal)) {
            return redirect()->route($modulo . '.Incidencias.index')
                ->with('error', 'No tienes acceso a esa incidencia.');
        }

        $miPersonalId = Auth::user()->personal?->id;
        if ($miPersonalId && $miPersonalId === $incidencia->personal_id) {
            return back()->with('error', 'No puedes justificar tu propia incidencia.');
        }

        if ($incidencia->justificada) {
            $incidencia->update([
                'justificada'     => false,
                'justificada_en'  => null,
                'justificada_por' => null,
            ]);
            $msg = 'La incidencia se marcó como NO justificada.';
        } else {
            $incidencia->update([
                'justificada'     => true,
                'justificada_en'  => now(),
                'justificada_por' => Auth::user()->id_usuario,
            ]);
            $msg = 'La incidencia fue justificada.';
        }

        return back()->with('success', $msg);
    }

    /**
     * Determina el módulo activo desde el nombre de la ruta, valida que el
     * usuario sea jefe del departamento, y devuelve los conjuntos de
     * rol_clave y puesto permitidos para registrar incidencias.
     *
     * @return array{0:string,1:array<int,string>,2:array<int,string>}
     */
    private function contexto(): array
    {
        $routeName = request()->route()?->getName() ?? '';
        $modulo    = strtoupper(explode('.', $routeName)[0] ?? '');

        if (! isset(self::MODULOS[$modulo])) {
            abort(404, 'Módulo no reconocido para incidencias.');
        }

        $rolClave = Auth::user()->personal?->rol_clave ?? '';

        if (! in_array($rolClave, self::MODULOS[$modulo]['roles_jefe'], true)) {
            abort(403, 'Solo el Jefe del Departamento puede gestionar incidencias.');
        }

        return [
            $modulo,
            self::MODULOS[$modulo]['roles_personal'],
            self::MODULOS[$modulo]['puestos_personal'],
        ];
    }

    /**
     * Personal que pertenece al área: coincide por rol_clave o por puesto
     * (cubre los registros legacy). Incluye activos e inactivos para que el
     * jefe pueda registrar incidencias también de quien aún figura en la
     * nómina aunque esté temporalmente dado de baja.
     *
     * @param array<int,string> $rolesPersonal
     * @param array<int,string> $puestosPersonal
     */
    private function empleadosDelArea(array $rolesPersonal, array $puestosPersonal)
    {
        return Personal::where(function ($q) use ($rolesPersonal, $puestosPersonal) {
                $q->whereIn('rol_clave', $rolesPersonal)
                  ->orWhereIn('puesto', $puestosPersonal);
            })
            ->orderBy('activo', 'desc')
            ->orderBy('apellido')
            ->get();
    }

    /**
     * @param array<int,string> $rolesPersonal
     * @param array<int,string> $puestosPersonal
     */
    private function perteneceAlArea(?Personal $empleado, array $rolesPersonal, array $puestosPersonal): bool
    {
        if (! $empleado) {
            return false;
        }
        return in_array($empleado->rol_clave, $rolesPersonal, true)
            || in_array($empleado->puesto, $puestosPersonal, true);
    }
}
