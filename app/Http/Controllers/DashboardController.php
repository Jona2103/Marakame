<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\EvolutionNote;
use App\Models\Patient;
use App\Models\Receipt;
use App\Models\TherapySession;
use App\Models\VitalSign;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard principal — muestra KPIs adaptados al rol del usuario.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $stats = [
            'active_patients'    => Patient::active()->count(),
            'total_patients'     => Patient::count(),
            'leads'              => Patient::leads()->count(),
            'discharged'         => Patient::discharged()->count(),
            'active_admissions'  => Admission::active()->count(),
            'today_sessions'     => TherapySession::today()->count(),
            'upcoming_sessions'  => TherapySession::upcoming()->take(5)->get(),
            'pending_receipts'   => Receipt::pending()->count(),
            'pending_amount'     => Receipt::pending()->sum('amount'),
            'vital_alerts'       => VitalSign::alerts()->recent(24)->count(),
            'unsigned_notes'     => EvolutionNote::unsigned()->count(),
        ];

        // Últimos 5 pacientes activos
        $stats['recent_patients'] = Patient::active()
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        // Últimas 5 notas de evolución
        $stats['recent_notes'] = EvolutionNote::with('patient', 'author')
            ->orderByDesc('note_date')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'user'));
    }
}
