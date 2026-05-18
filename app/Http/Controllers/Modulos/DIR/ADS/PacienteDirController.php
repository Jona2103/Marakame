<?php

namespace App\Http\Controllers\Modulos\DIR\ADS;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class PacienteDirController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();
        if ($search = $request->input('search')) {
            $query->search($search);
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        $patients = $query->orderByDesc('created_at')->paginate(15);
        return view('modulos.dir.ads.pacientes.index', compact('patients'));
    }

    public function show(Patient $paciente)
    {
        $paciente->load([
            'activeAdmission',
            'latestVitals',
            'activeTreatmentPlan',
            'therapySessions'   => fn($q) => $q->orderByDesc('session_date')->take(10),
            'evolutionNotes'    => fn($q) => $q->with('author')->orderByDesc('note_date')->take(10),
            'receipts'          => fn($q) => $q->orderByDesc('created_at')->take(10),
            'vitalSigns'        => fn($q) => $q->orderByDesc('recorded_at')->take(20),
        ]);
        return view('modulos.dir.ads.pacientes.show', ['patient' => $paciente]);
    }
}
