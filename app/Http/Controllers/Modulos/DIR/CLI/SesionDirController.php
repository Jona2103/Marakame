<?php

namespace App\Http\Controllers\Modulos\DIR\CLI;

use App\Http\Controllers\Controller;
use App\Models\TherapySession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SesionDirController extends Controller
{
    public function index(Request $request)
    {
        $query = TherapySession::with('patient', 'therapist');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($request->boolean('today')) {
            $query->whereDate('session_date', today());
        }

        $sessions = $query->orderByDesc('session_date')->paginate(25);
        return view('modulos.dir.cli.sesiones.index', compact('sessions'));
    }

    public function show(TherapySession $sesion)
    {
        $sesion->load('patient', 'therapist', 'treatmentPlan');
        return view('modulos.dir.cli.sesiones.show', compact('sesion'));
    }
}
