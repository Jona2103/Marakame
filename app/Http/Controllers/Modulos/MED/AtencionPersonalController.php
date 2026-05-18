<?php

namespace App\Http\Controllers\Modulos\MED;

use App\Http\Controllers\Controller;
use App\Models\AtencionPersonal;
use App\Models\User;
use Illuminate\Http\Request;

class AtencionPersonalController extends Controller
{
    public function index(Request $request)
    {
        $query = AtencionPersonal::with('personal', 'medico');

        if ($personalId = $request->input('personal_id')) {
            $query->where('personal_id', $personalId);
        }

        $atenciones = $query->orderByDesc('fecha')->paginate(25);

        return view('modulos.med.atencion-personal.index', compact('atenciones'));
    }

    public function create(Request $request)
    {
        $empleados = User::with('personal.areaRelation')->get()->sortBy('name');

        $areaMap = $empleados->mapWithKeys(fn($u) => [
            $u->getKey() => $u->department !== 'N/A' ? $u->department : '',
        ]);

        return view('modulos.med.atencion-personal.create', compact('empleados', 'areaMap'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'personal_id'            => 'required|exists:users,id',
            'fecha'                  => 'required|date',
            'area'                   => 'nullable|string|max:100',
            'ta_sistolica'           => 'nullable|integer|between:60,250',
            'ta_diastolica'          => 'nullable|integer|between:30,150',
            'frecuencia_cardiaca'    => 'nullable|integer|between:30,220',
            'frecuencia_respiratoria'=> 'nullable|integer|between:8,60',
            'temperatura'            => 'nullable|numeric|between:34,42',
            'alergias'               => 'nullable|string',
            'enfermedades_cronicas'  => 'nullable|string',
            'cirugias'               => 'nullable|string',
            'motivo_atencion'        => 'required|string',
            'diagnostico'            => 'nullable|string',
            'tratamiento'            => 'nullable|string',
        ]);

        $validated['medico_id'] = $request->user()->id_usuario;

        $atencion = AtencionPersonal::create($validated);

        return redirect()
            ->route('MED.AtencionPersonal.show', $atencion)
            ->with('success', 'Atención médica registrada.');
    }

    public function show(AtencionPersonal $atencion_personal)
    {
        $atencion_personal->load('personal', 'medico');

        return view('modulos.med.atencion-personal.show', [
            'atencion' => $atencion_personal,
        ]);
    }
}
