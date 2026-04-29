<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\EvolutionNote;
use App\Models\Patient;
use Illuminate\Http\Request;

class NotaEvolucionController extends Controller
{
    public function index(Request $request)
    {
        $query = EvolutionNote::with('patient', 'author');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($type = $request->input('note_type')) {
            $query->ofType($type);
        }

        if ($request->boolean('unsigned')) {
            $query->unsigned();
        }

        $notes = $query->orderByDesc('note_date')->paginate(15);

        return view('modulos.cli.notas.index', compact('notes'));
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
