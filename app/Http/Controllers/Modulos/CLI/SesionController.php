<?php

namespace App\Http\Controllers\Modulos\CLI;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\TherapySession;
use Illuminate\Http\Request;

class SesionController extends Controller
{
    public function index(Request $request)
    {
        $query = TherapySession::with('patient', 'therapist');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($request->boolean('today')) {
            $query->today();
        }

        $sessions = $query->orderByDesc('session_date')->paginate(15);

        return view('modulos.cli.sesiones.index', compact('sessions'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('modulos.cli.sesiones.create', compact('patients', 'selectedPatientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'        => 'required|exists:patients,id',
            'session_date'      => 'required|date',
            'session_type'      => 'required|in:individual,group,family,occupational,crisis',
            'modality'          => 'required|in:presential,telemedicine',
            'duration_minutes'  => 'required|integer|min:15|max:180',
            'session_topic'     => 'nullable|string',
            'patient_mood'      => 'nullable|string',
            'session_notes'     => 'required|string',
            'homework'          => 'nullable|string',
            'next_session_plan' => 'nullable|string',
            'status'            => 'required|in:scheduled,completed,cancelled,no_show',
        ]);

        $user = $request->user();
        $validated['therapist_id'] = $user->id;
        $validated['author_role']  = $user->role;

        $session = TherapySession::create($validated);

        return redirect()
            ->route('CLI.Sesiones.show', $session)
            ->with('success', 'Sesión registrada.');
    }

    public function show(TherapySession $sesione)
    {
        $sesione->load('patient', 'therapist');

        return view('modulos.cli.sesiones.show', ['session' => $sesione]);
    }

    public function edit(TherapySession $sesione)
    {
        $patients = Patient::active()->orderBy('last_name')->get();

        return view('modulos.cli.sesiones.edit', ['session' => $sesione, 'patients' => $patients]);
    }

    public function update(Request $request, TherapySession $sesione)
    {
        $validated = $request->validate([
            'session_date'      => 'required|date',
            'session_type'      => 'required|in:individual,group,family,occupational,crisis',
            'modality'          => 'required|in:presential,telemedicine',
            'duration_minutes'  => 'required|integer|min:15|max:180',
            'session_topic'     => 'nullable|string',
            'patient_mood'      => 'nullable|string',
            'session_notes'     => 'required|string',
            'homework'          => 'nullable|string',
            'next_session_plan' => 'nullable|string',
            'status'            => 'required|in:scheduled,completed,cancelled,no_show',
        ]);

        $sesione->update($validated);

        return redirect()
            ->route('CLI.Sesiones.show', $sesione)
            ->with('success', 'Sesión actualizada.');
    }

    public function destroy(TherapySession $sesione)
    {
        $sesione->delete();

        return redirect()
            ->route('CLI.Sesiones.index')
            ->with('success', 'Sesión eliminada.');
    }
}
