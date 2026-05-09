<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\EvolutionNote;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotaEvolucionController extends Controller
{
    private const ROLES_TER = ['coterapeuta', 'terapeuta_grupo', 'terapeuta_post', 'consejero_asignado'];

    private function personalId(): ?string
    {
        return DB::table('personal')
            ->join('usuarios', 'personal.id_usuario', '=', 'usuarios.id_usuario')
            ->where('usuarios.correo', auth()->user()->email)
            ->value('personal.id');
    }

    public function index(Request $request)
    {
        $expedienteId = $request->input('expediente_id');
        $tabActivo    = $request->input('tab', 'Psicología');

        $rolClave    = auth()->user()?->personal?->rol_clave ?? '';
        $esTerapeuta = in_array($rolClave, self::ROLES_TER);

        $expQuery = DB::table('EXPEDIENTE')
            ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
            ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
            ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona')
            ->select('EXPEDIENTE.UUID', 'persona.nombre', 'EXPEDIENTE.STATUS_ATENCION')
            ->orderByDesc('EXPEDIENTE.FECHA_APERTURA');

        if ($esTerapeuta) {
            $pid = $this->personalId();
            if ($pid) {
                $asignados = DB::table('SESION')
                    ->where('ID_PERSONAL', $pid)
                    ->pluck('ID_EXPEDIENTE')
                    ->unique()
                    ->values()
                    ->all();
                $expQuery->whereIn('EXPEDIENTE.UUID', $asignados);
            } else {
                $expQuery->whereRaw('1 = 0');
            }
        }

        $expedientes = $expQuery->get();

        $expediente = null;
        $sesionesTab = [];
        $tabNames = ['Psicología', 'Consejería', 'Familia', 'Evaluaciones', 'Seguimiento'];

        if ($expedienteId) {
            // Terapeutas can only query expedientes they appear in
            if ($esTerapeuta && !$expedientes->contains('UUID', $expedienteId)) {
                $expedienteId = null;
            }
        }

        if ($expedienteId) {
            $expediente = DB::table('EXPEDIENTE')
                ->join('pacientes', 'EXPEDIENTE.ID_PACIENTE_FK', '=', 'pacientes.id_paciente')
                ->join('aspirante', 'pacientes.id_aspirante',    '=', 'aspirante.id_aspirante')
                ->join('persona',   'aspirante.id_persona',      '=', 'persona.id_persona')
                ->where('EXPEDIENTE.UUID', $expedienteId)
                ->select('EXPEDIENTE.UUID', 'EXPEDIENTE.STATUS_ATENCION', 'persona.nombre')
                ->first();

            foreach ($tabNames as $tab) {
                $sesionesTab[$tab] = DB::table('SESION')
                    ->leftJoin('personal', 'SESION.ID_PERSONAL', '=', 'personal.id')
                    ->where('SESION.ID_EXPEDIENTE', $expedienteId)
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
        }

        return view('modulos.cli.notas.index', compact(
            'expedientes', 'expediente', 'expedienteId',
            'sesionesTab', 'tabNames', 'tabActivo'
        ));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');
        $user = $request->user();

        $allowedTypes = EvolutionNote::ALLOWED_NOTE_TYPES[$user->role] ?? [];

        $admissions = $selectedPatientId
            ? Admission::where('patient_id', $selectedPatientId)->orderByDesc('admission_date')->get()
            : collect();

        $nextSesion = $selectedPatientId
            ? EvolutionNote::where('patient_id', $selectedPatientId)->count() + 1
            : 1;

        return view('modulos.med.nota-evolucion.create', compact('patients', 'selectedPatientId', 'allowedTypes', 'admissions', 'nextSesion'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $allowedTypes = EvolutionNote::ALLOWED_NOTE_TYPES[$user->role] ?? [];

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id,deleted_at,NULL',
            'note_date'  => 'required|date',
            'note_type'  => 'required|in:' . implode(',', $allowedTypes),
            'subjective' => 'nullable|string',
            'objective'  => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan'       => 'nullable|string',
            'content'    => 'required|string',
        ]);

        $validated["author_id"]   = $user->getKey();
        $validated['author_role'] = $user->role;

        $note = EvolutionNote::create($validated);

        return redirect()
            ->route('CLI.Notas.index', ['patient_id' => $note->patient_id])
            ->with('success', 'Nota de evolución registrada.');
    }

    public function show(EvolutionNote $nota)
    {
        return redirect()->route('MED.NotaEvolucion.index', ['patient_id' => $nota->patient_id]);
    }

    public function edit(EvolutionNote $nota)
    {
        if ($nota->is_signed) {
            return redirect()
                ->route('CLI.Notas.show', $nota)
                ->with('error', 'Las notas firmadas no pueden editarse (NOM-004).');
        }

        $user = request()->user();
        if ($user->getKey() !== $nota->author_id && !$user->isDirector()) {
            abort(403, 'Solo el autor puede editar esta nota.');
        }

        return view('modulos.med.nota-evolucion.edit', ['note' => $nota]);
    }

    public function update(Request $request, EvolutionNote $nota)
    {
        if ($nota->is_signed) {
            return back()->with('error', 'Las notas firmadas no pueden editarse (NOM-004).');
        }

        $validated = $request->validate([
            'subjective' => 'nullable|string',
            'objective'  => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan'       => 'nullable|string',
            'content'    => 'required|string',
        ]);

        $nota->update($validated);

        return redirect()
            ->route('CLI.Notas.show', $nota)
            ->with('success', 'Nota actualizada.');
    }

    public function sign(EvolutionNote $nota)
    {
        $user = request()->user();

        if ($user->getKey() !== $nota->author_id && !$user->isDirector()) {
            abort(403, 'Solo el autor puede firmar esta nota.');
        }

        $nota->sign();

        return redirect()
            ->route('CLI.Notas.show', $nota)
            ->with('success', 'Nota firmada. Ya no puede ser modificada.');
    }
}
