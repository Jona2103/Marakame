<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\ProtocoloDesintoxicacion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProtocoloDesintoxicacionController extends Controller
{
    public function index()
    {
        $protocolos = ProtocoloDesintoxicacion::with(['patient', 'admission'])
            ->activos()
            ->orderByDesc('inicio_detox')
            ->get();

        $completados = ProtocoloDesintoxicacion::with(['patient'])
            ->whereIn('estado', ['completado', 'complicado', 'transferido'])
            ->orderByDesc('fin_detox')
            ->limit(20)
            ->get();

        return view('modulos.med.detox.index', compact('protocolos', 'completados'));
    }

    public function create(Request $request)
    {
        $admisiones = Admission::with('patient')
            ->where('status', 'active')
            ->whereDoesntHave('protocoloDetox', fn ($q) => $q->where('estado', 'activo'))
            ->orderByDesc('admission_date')
            ->get();

        $selectedAdmisionId = $request->input('admission_id');

        return view('modulos.med.detox.create', compact('admisiones', 'selectedAdmisionId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'admission_id' => 'required|exists:admissions,id',
            'unidad' => 'required|in:dtox,unidad1_hombres,unidad2_mujeres',
            'cama' => 'nullable|string|max:20',
            'inicio_detox' => 'required|date',
            'sustancias' => 'nullable|array',
            'sustancias.*' => 'string|in:'.implode(',', array_keys(ProtocoloDesintoxicacion::SUSTANCIAS)),
            'nicotina_contrato' => 'boolean',
            'nicotina_contrato_fecha' => 'nullable|date|required_if:nicotina_contrato,1',
            'observaciones_ingreso' => 'nullable|string',
        ]);

        $admission = Admission::findOrFail($validated['admission_id']);

        $validated['patient_id'] = $admission->patient_id;
        $validated['creado_por'] = $request->user()->getKey();
        $validated['estado'] = 'activo';

        $protocolo = ProtocoloDesintoxicacion::create($validated);

        return redirect()
            ->route('MED.Detox.show', $protocolo)
            ->with('success', 'Protocolo de desintoxicación iniciado.');
    }

    public function show(ProtocoloDesintoxicacion $detox)
    {
        $detox->load([
            'patient',
            'admission',
            'creadoPor',
            'signosVitales.recordedBy',
            'medicamentos.registradoPor',
        ]);

        return view('modulos.med.detox.show', compact('detox'));
    }

    public function completar(Request $request, ProtocoloDesintoxicacion $detox)
    {
        if ($detox->esta_completado) {
            return back()->with('error', 'El protocolo ya está cerrado.');
        }

        $validated = $request->validate([
            'estado' => 'required|in:completado,complicado,transferido',
            'observaciones_egreso' => 'nullable|string',
            'fin_detox' => 'required|date|after:'.$detox->inicio_detox->format('Y-m-d\TH:i'),
        ]);

        // La validación se hace contra now(), no contra fin_detox, para evitar enviar fechas futuras
        $horasTranscurridas = $detox->inicio_detox->diffInHours(now());
        if ($horasTranscurridas < 24) {
            $horaMinima = $detox->inicio_detox->copy()->addHours(24)->format('d/m/Y H:i');
            $faltan = 24 - $horasTranscurridas;
            return back()->with('error', "El protocolo no puede cerrarse: faltan {$faltan}h para completar las 24 horas requeridas (hora mínima: {$horaMinima}).");
        }

        $detox->update($validated);

        return redirect()
            ->route('MED.Detox.show', $detox)
            ->with('success', 'Protocolo cerrado como: '.ProtocoloDesintoxicacion::ESTADOS[$validated['estado']]);
    }

    public function actualizarNicotina(Request $request, ProtocoloDesintoxicacion $detox)
    {
        $validated = $request->validate([
            'nicotina_contrato' => 'required|boolean',
            'nicotina_contrato_fecha' => 'nullable|date',
        ]);

        $detox->update($validated);

        return back()->with('success', 'Contrato de nicotina actualizado.');
    }
}
