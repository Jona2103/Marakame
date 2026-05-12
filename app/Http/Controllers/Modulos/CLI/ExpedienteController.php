<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExpedienteController extends Controller
{
    private function joinChain()
    {
        return DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona');
    }

    private function personalActual(): ?object
    {
        $personal = DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->select('personal.id')
            ->first();

        return $personal ?? DB::table('personal')->select('id')->first();
    }

    private const ROLES_TER = ['coterapeuta', 'terapeuta_grupo', 'terapeuta_post', 'consejero_asignado'];

    private function personalId(): ?string
    {
        $row = DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->value('personal.id');

        return $row;
    }

    private function expedientesAsignados(string $personalId): array
    {
        return DB::table('SESION')
            ->where('ID_PERSONAL', $personalId)
            ->pluck('ID_EXPEDIENTE')
            ->unique()
            ->values()
            ->all();
    }

    public function index()
    {
        $rolClave = auth()->user()?->personal?->rol_clave ?? '';
        $esTerapeuta = in_array($rolClave, self::ROLES_TER);

        $query = $this->joinChain()
            ->select(
                'EXPEDIENTE.UUID',
                'EXPEDIENTE.STATUS_ATENCION',
                'EXPEDIENTE.ORIGEN',
                'EXPEDIENTE.FECHA_APERTURA',
                'pacientes.id_paciente',
                'persona.nombre',
                'persona.edad',
                'persona.sexo'
            )
            ->orderByDesc('EXPEDIENTE.FECHA_APERTURA');

        if ($esTerapeuta) {
            $pid = $this->personalId();
            if ($pid) {
                $query->whereIn('EXPEDIENTE.UUID', $this->expedientesAsignados($pid));
            } else {
                $query->whereRaw('1 = 0'); // No personal record — show nothing
            }
        }

        $expedientes = $query->paginate(15);

        return view('modulos.cli.expediente.index', compact('expedientes'));
    }

    public function show(string $uuid)
    {
        $rolClave = auth()->user()?->personal?->rol_clave ?? '';
        if (in_array($rolClave, self::ROLES_TER)) {
            $pid = $this->personalId();
            $permitido = $pid && in_array($uuid, $this->expedientesAsignados($pid));
            abort_if(!$permitido, 403, 'No tienes acceso a este expediente.');
        }

        $expediente = $this->joinChain()
            ->where('EXPEDIENTE.UUID', $uuid)
            ->select(
                'EXPEDIENTE.UUID',
                'EXPEDIENTE.STATUS',
                'EXPEDIENTE.STATUS_ATENCION',
                'EXPEDIENTE.ORIGEN',
                'EXPEDIENTE.TIEMPO_ESPERA_MIN',
                'EXPEDIENTE.FECHA_APERTURA',
                'pacientes.id_paciente',
                'pacientes.fecha_de_ingreso',
                'pacientes.tipo_de_ingreso',
                'persona.nombre',
                'persona.edad',
                'persona.sexo',
                'persona.fecha_nac',
                'persona.lugar'
            )
            ->first();

        abort_if(!$expediente, 404);

        $specialTypes = ['Asignación Terapéutica', 'Asignación de Consejero', 'Extensión de Tratamiento'];

        $totalSesiones = DB::table('SESION')
            ->where('ID_EXPEDIENTE', $uuid)
            ->whereNotIn('TIPO_SESION', $specialTypes)
            ->count();

        // Sessions per clinical tab
        $tabNames = ['Psicología', 'Consejería', 'Familia', 'Evaluaciones', 'Seguimiento'];
        $sesionesTab = [];
        foreach ($tabNames as $tab) {
            $sesionesTab[$tab] = DB::table('SESION')
                ->leftJoin('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
                ->where('SESION.ID_EXPEDIENTE', $uuid)
                ->where('SESION.TIPO_SESION', 'LIKE', $tab . '%')
                ->select(
                    'SESION.UUID as sesion_uuid',
                    'SESION.FECHA',
                    'SESION.TIPO_SESION',
                    'SESION.DESCRIPCION',
                    'SESION.OBSERVACIONES',
                    'SESION.DURACION_MINUTOS',
                    'personal.nombre as terapeuta_nombre',
                    'personal.apellido as terapeuta_apellido'
                )
                ->orderByDesc('SESION.FECHA')
                ->get();
        }

        // Treatment extension status
        $extendido = DB::table('SESION')
            ->where('ID_EXPEDIENTE', $uuid)
            ->where('TIPO_SESION', 'Extensión de Tratamiento')
            ->exists();
        $maxDiasTratamiento = $extendido ? 45 : 35;

        // Calendar data
        $fechaApertura = $expediente->FECHA_APERTURA
            ? Carbon::parse($expediente->FECHA_APERTURA)->startOfDay()
            : null;
        $diasTratamiento = $fechaApertura
            ? max(1, (int) $fechaApertura->diffInDays(now()->startOfDay()) + 1)
            : null;

        $sessionDates = DB::table('SESION')
            ->where('ID_EXPEDIENTE', $uuid)
            ->whereNotIn('TIPO_SESION', $specialTypes)
            ->pluck('FECHA')
            ->map(fn($f) => Carbon::parse($f)->format('Y-m-d'))
            ->toArray();

        // Assigned therapist
        $terapeutaAsignado = DB::table('SESION')
            ->join('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
            ->where('SESION.ID_EXPEDIENTE', $uuid)
            ->where('SESION.TIPO_SESION', 'Asignación Terapéutica')
            ->select('personal.id', 'personal.nombre', 'personal.apellido')
            ->orderByDesc('SESION.FECHA')
            ->first();

        if (!$terapeutaAsignado) {
            $terapeutaAsignado = DB::table('SESION')
                ->join('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
                ->where('SESION.ID_EXPEDIENTE', $uuid)
                ->whereNotIn('SESION.TIPO_SESION', $specialTypes)
                ->select('personal.id', 'personal.nombre', 'personal.apellido')
                ->orderByDesc('SESION.FECHA')
                ->first();
        }

        // Assigned consejero
        $consejeroAsignado = DB::table('SESION')
            ->join('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
            ->where('SESION.ID_EXPEDIENTE', $uuid)
            ->where('SESION.TIPO_SESION', 'Asignación de Consejero')
            ->select('personal.id', 'personal.nombre', 'personal.apellido')
            ->orderByDesc('SESION.FECHA')
            ->first();

        $rolesTerapeutas = ['coterapeuta', 'terapeuta_post', 'encargada_familia', 'terapeuta_grupo'];
        $todoPersonal = DB::table('personal')
            ->whereIn('rol_clave', $rolesTerapeutas)
            ->select('id', 'nombre', 'apellido', 'rol_clave')
            ->orderBy('nombre')
            ->get();

        $todosConsejeros = DB::table('personal')
            ->where('rol_clave', 'consejero_asignado')
            ->select('id', 'nombre', 'apellido')
            ->orderBy('nombre')
            ->get();

        return view('modulos.cli.expediente.show', compact(
            'expediente', 'totalSesiones',
            'tabNames', 'sesionesTab',
            'diasTratamiento', 'fechaApertura', 'sessionDates',
            'terapeutaAsignado', 'todoPersonal',
            'consejeroAsignado', 'todosConsejeros',
            'extendido', 'maxDiasTratamiento'
        ));
    }

    public function asignar(Request $request, string $uuid)
    {
        $request->validate(['terapeuta_id' => 'required|string']);

        $personal = DB::table('personal')->where('id', $request->terapeuta_id)->first();
        abort_if(!$personal, 404);

        $expediente = DB::table('EXPEDIENTE')->where('UUID', $uuid)->first();
        abort_if(!$expediente, 404);

        $sesionUuid = (string) Str::uuid();

        DB::table('SESION')->insert([
            'UUID'             => $sesionUuid,
            'ID_EXPEDIENTE'    => $uuid,
            'ID_PERSONAL'      => $request->terapeuta_id,
            'FECHA'            => now(),
            'TIPO_SESION'      => 'Asignación Terapéutica',
            'DESCRIPCION'      => 'Terapeuta asignado al caso por el Jefe Clínico.',
            'OBSERVACIONES'    => null,
            'DURACION_MINUTOS' => 0,
        ]);

        DB::table('HIST_SESIONES')->insert([
            'ID_EXPEDIENTE' => $uuid,
            'ID_SESION'     => $sesionUuid,
        ]);

        return back()->with('success', 'Terapeuta asignado exitosamente.');
    }

    public function asignarConsejero(Request $request, string $uuid)
    {
        $request->validate(['consejero_id' => 'required|string']);

        $personal = DB::table('personal')->where('id', $request->consejero_id)->first();
        abort_if(!$personal, 404);

        $expediente = DB::table('EXPEDIENTE')->where('UUID', $uuid)->first();
        abort_if(!$expediente, 404);

        $sesionUuid = (string) Str::uuid();

        DB::table('SESION')->insert([
            'UUID'             => $sesionUuid,
            'ID_EXPEDIENTE'    => $uuid,
            'ID_PERSONAL'      => $request->consejero_id,
            'FECHA'            => now(),
            'TIPO_SESION'      => 'Asignación de Consejero',
            'DESCRIPCION'      => 'Consejero asignado al caso por el Jefe Clínico.',
            'OBSERVACIONES'    => null,
            'DURACION_MINUTOS' => 0,
        ]);

        DB::table('HIST_SESIONES')->insert([
            'ID_EXPEDIENTE' => $uuid,
            'ID_SESION'     => $sesionUuid,
        ]);

        return back()->with('success', 'Consejero asignado exitosamente.');
    }

    public function extender(string $uuid)
    {
        $expediente = DB::table('EXPEDIENTE')->where('UUID', $uuid)->first();
        abort_if(!$expediente, 404);

        $exists = DB::table('SESION')
            ->where('ID_EXPEDIENTE', $uuid)
            ->where('TIPO_SESION', 'Extensión de Tratamiento')
            ->exists();

        if ($exists) {
            DB::table('SESION')
                ->where('ID_EXPEDIENTE', $uuid)
                ->where('TIPO_SESION', 'Extensión de Tratamiento')
                ->delete();

            return back()->with('success', 'Tratamiento reducido a 35 días.');
        }

        $personal    = $this->personalActual();
        $sesionUuid  = (string) Str::uuid();

        DB::table('SESION')->insert([
            'UUID'             => $sesionUuid,
            'ID_EXPEDIENTE'    => $uuid,
            'ID_PERSONAL'      => $personal?->id ?? DB::table('personal')->value('id'),
            'FECHA'            => now(),
            'TIPO_SESION'      => 'Extensión de Tratamiento',
            'DESCRIPCION'      => 'Período de tratamiento extendido a 45 días por el Jefe Clínico.',
            'OBSERVACIONES'    => null,
            'DURACION_MINUTOS' => 0,
        ]);

        DB::table('HIST_SESIONES')->insert([
            'ID_EXPEDIENTE' => $uuid,
            'ID_SESION'     => $sesionUuid,
        ]);

        return back()->with('success', 'Tratamiento extendido a 45 días.');
    }
}
