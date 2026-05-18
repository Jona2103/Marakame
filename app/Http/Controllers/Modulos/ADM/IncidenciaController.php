<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Incidencia;
use App\Models\Personal;
use Illuminate\Http\Request;

class IncidenciaController extends Controller
{
    public function index(Request $request)
    {
        $query = Incidencia::with(['personal', 'registradoPor.personal']);

        if ($personal_id = $request->input('personal_id')) {
            $query->where('personal_id', $personal_id);
        }

        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }

        if ($fecha_desde = $request->input('fecha_desde')) {
            $query->where('fecha', '>=', $fecha_desde);
        }

        if ($fecha_hasta = $request->input('fecha_hasta')) {
            $query->where('fecha', '<=', $fecha_hasta);
        }

        $incidencias = $query->orderBy('fecha', 'desc')->paginate(20)->withQueryString();

        $empleados = Personal::orderBy('apellido')->get();

        $total              = Incidencia::count();
        $retardos           = Incidencia::where('tipo', 'retardo')->count();
        $faltasJustificadas = Incidencia::where('tipo', 'falta_justificada')->count();
        $faltasInjustificadas = Incidencia::where('tipo', 'falta_injustificada')->count();

        return view('modulos.adm.incidencias.index', compact(
            'incidencias', 'empleados', 'total', 'retardos', 'faltasJustificadas', 'faltasInjustificadas'
        ));
    }

    public function create()
    {
        $empleados = Personal::orderBy('apellido')->get();
        return view('modulos.adm.incidencias.create', compact('empleados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'personal_id'  => 'required|exists:personal,id',
            'tipo'         => 'required|in:retardo,falta_justificada,falta_injustificada,ausencia_temporal',
            'fecha'        => 'required|date|before_or_equal:today',
            'descripcion'  => 'nullable|string|max:500',
        ]);

        $validated['registrado_por'] = auth()->user()->id_usuario;

        if ($request->boolean('justificada')) {
            $miPersonalId = auth()->user()->personal?->id;
            if ($miPersonalId && $miPersonalId === (int) $validated['personal_id']) {
                return back()->withInput()->with('error', 'No puedes justificar tu propia incidencia.');
            }
            $validated['justificada']     = true;
            $validated['justificada_en']  = now();
            $validated['justificada_por'] = auth()->user()->id_usuario;
        }

        Incidencia::create($validated);

        return redirect()->route('ADM.Incidencias.index')
            ->with('success', 'Incidencia registrada correctamente.');
    }

    public function show(Incidencia $incidencia)
    {
        $incidencia->load(['personal', 'registradoPor']);
        return view('modulos.adm.incidencias.show', compact('incidencia'));
    }

    public function destroy(Incidencia $incidencia)
    {
        $incidencia->delete();

        return redirect()->route('ADM.Incidencias.index')
            ->with('success', 'Incidencia eliminada.');
    }

    /**
     * Alterna el estado de justificación de la incidencia.
     * Registra usuario y timestamp al marcarla justificada; los limpia al revertir.
     */
    public function justificar(Incidencia $incidencia)
    {
        $miPersonalId = auth()->user()->personal?->id;
        if ($miPersonalId && $miPersonalId === $incidencia->personal_id) {
            return back()->with('error', 'No puedes justificar tu propia incidencia.');
        }

        if ($incidencia->justificada) {
            $incidencia->update([
                'justificada'     => false,
                'justificada_en'  => null,
                'justificada_por' => null,
            ]);
            $msg = 'La incidencia se marcó como NO justificada.';
        } else {
            $incidencia->update([
                'justificada'     => true,
                'justificada_en'  => now(),
                'justificada_por' => auth()->user()->id_usuario,
            ]);
            $msg = 'La incidencia fue justificada.';
        }

        return back()->with('success', $msg);
    }
}
