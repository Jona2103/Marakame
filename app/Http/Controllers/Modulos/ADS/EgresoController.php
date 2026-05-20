<?php

namespace App\Http\Controllers\Modulos\ADS;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Egreso;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EgresoController extends Controller
{
    public function index(Request $request)
    {
        $egresos = Egreso::with(['patient', 'egresadoPor'])
            ->latest()
            ->paginate(15);

        $camas = DB::table('camas as c')
            ->join('dormitorios as d', 'c.id_dormitorio', '=', 'd.id_dormitorio')
            ->leftJoin('ocupacion as o', 'c.id_cama', '=', 'o.id_cama')
            ->leftJoin('pacientes as p', 'o.id_paciente', '=', 'p.id_paciente')
            ->select(
                'c.id_cama',
                'c.numero',
                'c.estado',
                'd.clave_dormitorio',
                'p.id_paciente',
                DB::raw('COALESCE(p.id_paciente, NULL) as ocupante_id')
            )
            ->orderBy('d.clave_dormitorio')
            ->orderBy('c.id_cama')
            ->get();

        $totalCamas = $camas->count();
        $camasLibres = $camas->where('estado', 'libre')->count();
        $camasOcupadas = $camas->where('estado', 'ocupada')->count();

        return view('modulos.ads.egresos.index', compact(
            'egresos', 'camas', 'totalCamas', 'camasLibres', 'camasOcupadas'
        ));
    }

    public function buscarPaciente(Request $request)
    {
        $term = trim($request->input('q', ''));

        $pacientes = Patient::active()
            ->with('activeAdmission')
            ->when($term, fn ($q) => $q->search($term))
            ->limit(10)
            ->get(['id', 'first_name', 'last_name', 'folio']);

        return response()->json($pacientes->map(fn ($p) => [
            'id' => $p->id,
            'text' => "{$p->full_name} — {$p->folio}",
            'folio' => $p->folio,
            'admission_id' => $p->activeAdmission?->id,
        ]));
    }

    public function create(Request $request)
    {
        $patientId = $request->input('patient_id');

        $patient = $patientId
            ? Patient::active()->with('activeAdmission')->findOrFail($patientId)
            : null;

        $admission = $patient?->activeAdmission;

        return view('modulos.ads.egresos.create', compact('patient', 'admission'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'admission_id' => ['required', 'exists:admissions,id'],
            'fecha_egreso' => ['required', 'date', 'before_or_equal:today'],
            'tipo_egreso' => ['required', 'in:'.implode(',', array_keys(Egreso::$tiposEgreso))],
            'motivo' => ['nullable', 'string', 'max:2000'],
            'recomendaciones' => ['nullable', 'string', 'max:2000'],
            'destino_transferencia' => ['nullable', 'required_if:tipo_egreso,transferencia', 'string', 'max:255'],
            'responsable_familiar' => ['nullable', 'string', 'max:255'],
            'relacion_responsable' => ['nullable', 'string', 'max:100'],
            'telefono_responsable' => ['nullable', 'string', 'max:20'],
        ]);

        $patient = Patient::active()->findOrFail($data['patient_id']);
        $admission = Admission::active()->where('patient_id', $patient->id)->findOrFail($data['admission_id']);

        DB::transaction(function () use ($data, $patient, $admission) {
            // 1. Crear registro de egreso
            $egreso = Egreso::create([
                ...$data,
                'egresado_por' => Auth::user()->id_usuario,
            ]);

            // 2. Cerrar la admisión
            $admission->update([
                'status' => 'discharged',
                'discharge_date' => $data['fecha_egreso'],
                'discharge_reason' => $data['motivo'],
                'discharge_recommendations' => $data['recomendaciones'],
                'discharge_type' => $data['tipo_egreso'],
                'responsible_family_member' => $data['responsable_familiar'],
                'responsible_relationship' => $data['relacion_responsable'],
                'responsible_phone' => $data['telefono_responsable'],
            ]);

            // 3. Actualizar estado del paciente
            $patient->update(['status' => 'discharged']);

            // 4. Liberar cama en sistema de ocupación
            DB::table('ocupacion')
                ->where('id_paciente', function ($sub) use ($patient) {
                    $sub->select('id_paciente')
                        ->from('pacientes')
                        ->where('id_aspirante', $patient->id_aspirante)
                        ->limit(1);
                })
                ->delete();

            // 5. Notificar a Recursos Materiales
            DB::table('notificaciones_jefe')->insert([
                'tipo' => 'egreso_paciente',
                'titulo' => 'Egreso de paciente — liberar recursos',
                'descripcion' => "El paciente {$patient->full_name} ({$patient->folio}) ha egresado. Tipo: ".Egreso::$tiposEgreso[$egreso->tipo_egreso].". Cama {$admission->bed_number} disponible.",
                'para_rol' => 'encargada_materiales',
                'solicitado_por' => Auth::user()->id_usuario,
                'referencia_id' => $egreso->id,
                'estatus' => 'pendiente',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $egreso;
        });

        return redirect()->route('ADS.Egresos.index')
            ->with('success', "Egreso de {$patient->full_name} registrado correctamente.");
    }

    public function show(Egreso $egreso)
    {
        $egreso->load(['patient', 'admission', 'egresadoPor']);

        return view('modulos.ads.egresos.show', compact('egreso'));
    }

    public function readmitir(Egreso $egreso)
    {
        $patient = $egreso->patient;

        if ($patient->status !== 'discharged') {
            return back()->with('error', 'El paciente no está en estado de egreso.');
        }

        $patient->update(['status' => 'lead']);

        return redirect()->route('ADS.Admisiones.index')
            ->with('success', "Paciente {$patient->full_name} re-ingresado al pipeline de admisión.");
    }

    public function setCamaEstado(Request $request, int $idCama)
    {
        $data = $request->validate([
            'estado' => ['required', 'in:libre,ocupada,en_limpieza,reservada'],
        ]);

        DB::table('camas')->where('id_cama', $idCama)->update(['estado' => $data['estado']]);

        return response()->json(['ok' => true]);
    }
}
