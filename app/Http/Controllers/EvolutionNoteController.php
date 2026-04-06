<?php

namespace App\Http\Controllers;

use App\Models\EvolutionNote;
use App\Models\Patient;
use Illuminate\Http\Request;

class EvolutionNoteController extends Controller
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

        return view('clinical.notes.index', compact('notes'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');
        $user = $request->user();

        // Tipos de nota que este rol puede crear
        $allowedTypes = EvolutionNote::ALLOWED_NOTE_TYPES[$user->role] ?? [];

        return view('clinical.notes.create', compact('patients', 'selectedPatientId', 'allowedTypes'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $allowedTypes = EvolutionNote::ALLOWED_NOTE_TYPES[$user->role] ?? [];

        $validated = $request->validate([
            'patient_id'  => 'required|exists:patients,id',
            'note_date'   => 'required|date',
            'note_type'   => 'required|in:' . implode(',', $allowedTypes),
            'subjective'  => 'nullable|string',
            'objective'   => 'nullable|string',
            'assessment'  => 'nullable|string',
            'plan'        => 'nullable|string',
            'content'     => 'required|string',
        ]);

        $validated['author_id']   = $user->id;
        $validated['author_role'] = $user->role;

        $note = EvolutionNote::create($validated);

        return redirect()
            ->route('notes.show', $note)
            ->with('success', 'Nota de evolución registrada.');
    }

    public function show(EvolutionNote $note)
    {
        $note->load('patient', 'author');

        return view('clinical.notes.show', compact('note'));
    }

    public function edit(EvolutionNote $note)
    {
        // NOM-004: notas firmadas son inmutables
        if ($note->is_signed) {
            return redirect()
                ->route('notes.show', $note)
                ->with('error', 'Las notas firmadas no pueden editarse (NOM-004).');
        }

        $user = request()->user();
        if ($user->id !== $note->author_id && !$user->isDirector()) {
            abort(403, 'Solo el autor puede editar esta nota.');
        }

        return view('clinical.notes.edit', compact('note'));
    }

    public function update(Request $request, EvolutionNote $note)
    {
        if ($note->is_signed) {
            return back()->with('error', 'Las notas firmadas no pueden editarse (NOM-004).');
        }

        $validated = $request->validate([
            'subjective' => 'nullable|string',
            'objective'  => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan'       => 'nullable|string',
            'content'    => 'required|string',
        ]);

        $note->update($validated);

        return redirect()
            ->route('notes.show', $note)
            ->with('success', 'Nota actualizada.');
    }

    /**
     * Firmar una nota (hacerla inmutable).
     */
    public function sign(EvolutionNote $note)
    {
        $user = request()->user();

        if ($user->id !== $note->author_id && !$user->isDirector()) {
            abort(403, 'Solo el autor puede firmar esta nota.');
        }

        $note->sign();

        return redirect()
            ->route('notes.show', $note)
            ->with('success', 'Nota firmada. Ya no puede ser modificada.');
    }
}
