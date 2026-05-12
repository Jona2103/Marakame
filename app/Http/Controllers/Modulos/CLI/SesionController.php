<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SesionController extends Controller
{
    /* ── helpers ─────────────────────────────────────── */

    private function queryExpedienteConNombre()
    {
        return DB::table('EXPEDIENTE')
            ->join('pacientes',  'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante',  'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',    'aspirante.id_persona',      '=', 'persona.id_persona');
    }

    private function personalActual(): ?object
    {
        // Buscar por email del usuario logueado
        $personal = DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->select('personal.id')
            ->first();

        // Fallback: primer personal disponible (solo para desarrollo)
        return $personal ?? DB::table('personal')->select('id')->first();
    }

    /* ── index ────────────────────────────────────────── */

    public function index(Request $request)
    {
        $expedienteId = $request->input('expediente_id');

        $query = DB::table('SESION')->orderByDesc('FECHA');

        if ($expedienteId) {
            $query->where('ID_EXPEDIENTE', $expedienteId);
        }

        $sessions = $query->paginate(15);

        return view('modulos.cli.sesiones.index', compact('sessions'));
    }

    /* ── create ───────────────────────────────────────── */

    public function create(Request $request)
    {
        $expedienteId       = $request->input('expediente_id');
        $tab                = $request->input('tab');
        $expediente         = null;
        $pacienteNombre     = null;
        $sesionesAnteriores = collect();
        $numerSesion        = 1;
        $ultimoObjetivo     = null;

        if ($expedienteId) {
            $row = $this->queryExpedienteConNombre()
                ->where('EXPEDIENTE.UUID', $expedienteId)
                ->select('EXPEDIENTE.*', 'persona.nombre as nombre_paciente')
                ->first();

            if ($row) {
                $expediente     = $row;
                $pacienteNombre = $row->nombre_paciente;

                $sesionesAnteriores = DB::table('SESION')
                    ->where('ID_EXPEDIENTE', $expedienteId)
                    ->where('TIPO_SESION', '!=', 'Asignación Terapéutica')
                    ->orderByDesc('FECHA')
                    ->limit(5)
                    ->get();

                $numerSesion = DB::table('SESION')
                    ->where('ID_EXPEDIENTE', $expedienteId)
                    ->where('TIPO_SESION', '!=', 'Asignación Terapéutica')
                    ->count() + 1;

                $ultimoObjetivo = $sesionesAnteriores->first()?->OBSERVACIONES;
            }
        }

        $expedientesEnEspera = collect();
        if (!$expediente) {
            $expedientesEnEspera = $this->queryExpedienteConNombre()
                ->whereIn('EXPEDIENTE.STATUS_ATENCION', ['en_espera', 'en_sesion'])
                ->select('EXPEDIENTE.UUID', 'persona.nombre as nombre_paciente')
                ->get();
        }

        return view('modulos.cli.sesiones.create', compact(
            'expedienteId', 'expediente', 'pacienteNombre',
            'sesionesAnteriores', 'numerSesion', 'ultimoObjetivo',
            'expedientesEnEspera', 'tab'
        ));
    }

    /* ── store ────────────────────────────────────────── */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expediente_id'    => 'required|string',
            'session_date'     => 'required|date',
            'tab'              => 'nullable|string|max:100',
            'session_type'     => 'required|string|max:100',
            'session_notes'    => 'required|string',
            'objetivo'         => 'nullable|string|max:500',
            'duration_minutes' => 'required|integer|min:1|max:480',
        ]);

        // Enforce 08:00–16:00 session window
        $dt   = Carbon::parse($validated['session_date']);
        $hour = (int) $dt->format('H');
        if ($hour < 8 || $hour >= 16) {
            return back()->withInput()->withErrors([
                'session_date' => 'Las sesiones solo pueden registrarse entre 08:00 y 16:00.',
            ]);
        }

        // No two sessions for the same patient at the exact same date+time
        $duplicate = DB::table('SESION')
            ->where('ID_EXPEDIENTE', $validated['expediente_id'])
            ->where('FECHA', $validated['session_date'])
            ->exists();
        if ($duplicate) {
            return back()->withInput()->withErrors([
                'session_date' => 'Ya existe una sesión registrada para este paciente en esa fecha y hora.',
            ]);
        }

        $personal = $this->personalActual();
        if (!$personal) {
            return back()->withInput()->withErrors([
                'general' => 'No se encontró su perfil de personal. Contacte al administrador.',
            ]);
        }

        $tipoSesion = !empty($validated['tab'])
            ? $validated['tab'] . ' — ' . $validated['session_type']
            : $validated['session_type'];

        $uuid = (string) Str::uuid();

        DB::table('SESION')->insert([
            'UUID'             => $uuid,
            'ID_EXPEDIENTE'    => $validated['expediente_id'],
            'ID_PERSONAL'      => $personal->id,
            'FECHA'            => $validated['session_date'],
            'TIPO_SESION'      => $tipoSesion,
            'DESCRIPCION'      => $validated['session_notes'],
            'OBSERVACIONES'    => $validated['objetivo'] ?? null,
            'DURACION_MINUTOS' => $validated['duration_minutes'],
        ]);

        DB::table('HIST_SESIONES')->insert([
            'ID_EXPEDIENTE' => $validated['expediente_id'],
            'ID_SESION'     => $uuid,
        ]);

        DB::table('EXPEDIENTE')
            ->where('UUID', $validated['expediente_id'])
            ->update(['STATUS_ATENCION' => 'en_sesion']);

        return redirect()
            ->route('CLI.Expedientes.show', $validated['expediente_id'])
            ->with('success', 'Sesión registrada exitosamente.');
    }

    /* ── show / edit / update / destroy ──────────────── */

    public function show(string $uuid)
    {
        $sesion = DB::table('SESION')
            ->join('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
            ->where('SESION.UUID', $uuid)
            ->select('SESION.*', 'personal.nombre as terapeuta_nombre', 'personal.apellido as terapeuta_apellido')
            ->first();

        abort_if(!$sesion, 404);

        $expediente = $this->queryExpedienteConNombre()
            ->where('EXPEDIENTE.UUID', $sesion->ID_EXPEDIENTE)
            ->select('EXPEDIENTE.*', 'persona.nombre as nombre_paciente')
            ->first();

        return view('modulos.cli.sesiones.show', compact('sesion', 'expediente'));
    }

    public function pdf(string $uuid)
    {
        $sesion = DB::table('SESION')
            ->leftJoin('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
            ->where('SESION.UUID', $uuid)
            ->select('SESION.*', 'personal.nombre as terapeuta_nombre', 'personal.apellido as terapeuta_apellido')
            ->first();

        abort_if(!$sesion, 404);

        $expediente = $this->queryExpedienteConNombre()
            ->where('EXPEDIENTE.UUID', $sesion->ID_EXPEDIENTE)
            ->select('EXPEDIENTE.*', 'persona.nombre as nombre_paciente')
            ->first();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('modulos.cli.sesiones.pdf', compact('sesion', 'expediente'))
            ->setPaper('letter', 'portrait');

        return $pdf->stream('sesion_' . substr($uuid, 0, 8) . '.pdf');
    }

    public function edit(string $uuid)
    {
        $sesion = DB::table('SESION')->where('UUID', $uuid)->first();
        abort_if(!$sesion, 404);

        return view('modulos.cli.sesiones.edit', compact('sesion'));
    }

    public function update(Request $request, string $uuid)
    {
        $validated = $request->validate([
            'session_date'     => 'required|date',
            'session_type'     => 'required|string|max:100',
            'session_area'     => 'nullable|string|max:100',
            'session_notes'    => 'required|string',
            'homework'         => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1|max:480',
        ]);

        $tipoSesion = $validated['session_type'];
        if (!empty($validated['session_area'])) {
            $tipoSesion .= ' - ' . $validated['session_area'];
        }

        DB::table('SESION')->where('UUID', $uuid)->update([
            'FECHA'            => $validated['session_date'],
            'TIPO_SESION'      => $tipoSesion,
            'DESCRIPCION'      => $validated['session_notes'],
            'OBSERVACIONES'    => $validated['homework'] ?? null,
            'DURACION_MINUTOS' => $validated['duration_minutes'],
        ]);

        return redirect()->route('CLI.Sesiones.show', $uuid)->with('success', 'Sesión actualizada.');
    }

    public function destroy(string $uuid)
    {
        DB::table('HIST_SESIONES')->where('ID_SESION', $uuid)->delete();
        DB::table('SESION')->where('UUID', $uuid)->delete();

        return redirect()->route('CLI.dashboard')->with('success', 'Sesión eliminada.');
    }
}
