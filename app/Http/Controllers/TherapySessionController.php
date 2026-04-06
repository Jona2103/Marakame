<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\TherapySession;
use Illuminate\Http\Request;

class TherapySessionController extends Controller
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

        return view('clinical.sessions.index', compact('sessions'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('clinical.sessions.create', compact('patients', 'selectedPatientId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'session_date'     => 'required|date',
            'session_type'     => 'required|in:individual,group,family,occupational,crisis',
            'modality'         => 'required|in:presential,telemedicine',
            'duration_minutes' => 'required|integer|min:15|max:180',
            'session_topic'    => 'nullable|string',
            'patient_mood'     => 'nullable|string',
            'session_notes'    => 'required|string',
            'homework'         => 'nullable|string',
            'next_session_plan' => 'nullable|string',
            'status'           => 'required|in:scheduled,completed,cancelled,no_show',
        ]);

        $user = $request->user();
        $validated['therapist_id'] = $user->id;
        $validated['author_role']  = $user->role;

        $session = TherapySession::create($validated);

        return redirect()
            ->route('sessions.show', $session)
            ->with('success', 'Sesión registrada.');
    }

    public function show(TherapySession $session)
    {
        $session->load('patient', 'therapist');

        return view('clinical.sessions.show', compact('session'));
    }

    public function edit(TherapySession $session)
    {
        $patients = Patient::active()->orderBy('last_name')->get();

        return view('clinical.sessions.edit', compact('session', 'patients'));
    }

    public function update(Request $request, TherapySession $session)
    {
        $validated = $request->validate([
            'session_date'     => 'required|date',
            'session_type'     => 'required|in:individual,group,family,occupational,crisis',
            'modality'         => 'required|in:presential,telemedicine',
            'duration_minutes' => 'required|integer|min:15|max:180',
            'session_topic'    => 'nullable|string',
            'patient_mood'     => 'nullable|string',
            'session_notes'    => 'required|string',
            'homework'         => 'nullable|string',
            'next_session_plan' => 'nullable|string',
            'status'           => 'required|in:scheduled,completed,cancelled,no_show',
        ]);

        $session->update($validated);

        return redirect()
            ->route('sessions.show', $session)
            ->with('success', 'Sesión actualizada.');
    }

    public function destroy(TherapySession $session)
    {
        $session->delete();

        return redirect()
            ->route('sessions.index')
            ->with('success', 'Sesión eliminada.');
    }
}
