<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\InventarioMedico;
use App\Models\MedicamentoControlado;
use App\Models\MovimientoInventarioMedico;
use App\Models\Patient;
use App\Models\Personal;
use Illuminate\Http\Request;

class MedicamentoControladoController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicamentoControlado::with('patient', 'registradoPor');

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        if ($fecha = $request->input('fecha')) {
            $query->whereDate('fecha', $fecha);
        }

        if ($clave = $request->input('clave')) {
            $query->where('clave', $clave);
        }

        $registros = $query->orderByDesc('fecha')->orderByDesc('hora')->paginate(30);

        return view('modulos.med.medicamento-controlado.index', compact('registros'));
    }

    public function create(Request $request)
    {
        $patients = Patient::active()->orderBy('last_name')->get();
        $selectedPatientId = $request->input('patient_id');

        $admissions = collect();
        if ($selectedPatientId) {
            $patient = Patient::find($selectedPatientId);
            $admissions = $patient?->admissions()->orderByDesc('admission_date')->get() ?? collect();
        }

        $medicamentosInventario = InventarioMedico::where('tipo', 'medicamento')
            ->orderBy('nombre')->get();

        $user = $request->user();
        $currentUserName = $user->name;

        $personalMedico = Personal::whereIn('rol_clave', [
            'doctor', 'medico', 'jefe_medico', 'nurse', 'enfermero', 'nutriologo', 'nutritionist',
        ])->orderBy('nombre')->get()
            ->map(fn ($p) => trim("{$p->nombre} {$p->apellido}"))
            ->filter()
            ->values();

        return view('modulos.med.medicamento-controlado.create', compact(
            'patients', 'selectedPatientId', 'admissions',
            'medicamentosInventario', 'currentUserName', 'personalMedico'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventario_medico_id' => 'nullable|exists:inventario_medico,id,deleted_at,NULL',
            'patient_id' => 'required|exists:patients,id,deleted_at,NULL',
            'admission_id' => 'nullable|exists:admissions,id',
            'protocolo_detox_id' => 'nullable|exists:protocolos_desintoxicacion,id',
            'fecha' => 'required|date',
            'hora' => 'required|date_format:H:i',
            'medicamento' => 'required|string|max:150',
            'clave' => 'required|integer|between:1,5',
            'presentacion' => 'nullable|string|max:100',
            'cantidad' => 'required|numeric|min:0.01',
            'unidad_cantidad' => 'nullable|string|max:30',
            'via_administracion' => 'nullable|string|max:50',
            'nombre_autorizo' => 'nullable|string|max:150',
            'nombre_administro' => 'nullable|string|max:150',
            'observaciones' => 'nullable|string',
        ]);

        $validated['registrado_por'] = $request->user()->id_usuario;

        $registro = MedicamentoControlado::create($validated);

        if (! empty($validated['inventario_medico_id'])) {
            MovimientoInventarioMedico::create([
                'inventario_medico_id' => $validated['inventario_medico_id'],
                'tipo_movimiento' => 'salida',
                'cantidad' => ceil($validated['cantidad']), // Descontar dosis enteras o manejar decimales si cambiamos la tabla
                'tipo_referencia' => 'MedicamentoControlado',
                'referencia_id' => $registro->id,
                'notas' => 'Administración a paciente (Folio: '.$registro->patient->folio.')',
                'creado_por' => $request->user()->id_usuario,
            ]);
        }

        if (! empty($validated['protocolo_detox_id'])) {
            return redirect()
                ->route('MED.Detox.show', $validated['protocolo_detox_id'])
                ->with('success', 'Medicamento registrado en el protocolo.');
        }

        return redirect()
            ->route('MED.MedicamentoControlado.index', ['patient_id' => $validated['patient_id']])
            ->with('success', 'Registro de medicamento guardado.');
    }

    public function show(MedicamentoControlado $medicamento_controlado)
    {
        $medicamento_controlado->load('patient', 'registradoPor', 'admission');

        return view('modulos.med.medicamento-controlado.show', [
            'registro' => $medicamento_controlado,
        ]);
    }
}
