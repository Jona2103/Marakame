<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Permiso;
use App\Models\Personal;
use Illuminate\Http\Request;

class PermisoController extends Controller
{
    public function index(Request $request)
    {
        $query = Permiso::with('personal');

        if ($personal_id = $request->input('personal_id')) {
            $query->where('personal_id', $personal_id);
        }

        if ($estatus = $request->input('estatus')) {
            $query->where('estatus', $estatus);
        }

        if ($tipo = $request->input('tipo')) {
            $query->where('tipo', $tipo);
        }

        $permisos = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        $empleados  = Personal::orderBy('apellido')->get();
        $total      = Permiso::count();
        $pendientes = Permiso::where('estatus', 'pendiente')->count();
        $aprobados  = Permiso::where('estatus', 'aprobado')->count();
        $rechazados = Permiso::where('estatus', 'rechazado')->count();

        return view('modulos.adm.permisos.index', compact(
            'permisos', 'empleados', 'total', 'pendientes', 'aprobados', 'rechazados'
        ));
    }

    public function create()
    {
        $empleados = Personal::orderBy('apellido')->get();
        $tipos = [
            'permiso_economico'   => 'Permiso Económico',
            'permiso_medico'      => 'Permiso Médico',
            'vacaciones'          => 'Vacaciones',
            'licencia_sin_goce'   => 'Licencia sin Goce de Sueldo',
            'otro'                => 'Otro',
        ];
        return view('modulos.adm.permisos.create', compact('empleados', 'tipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'personal_id'  => 'required|exists:personal,id',
            'tipo'         => 'required|in:permiso_economico,permiso_medico,vacaciones,licencia_sin_goce,otro',
            'fecha_inicio' => 'required|date',
            'fecha_fin'    => 'required|date|after_or_equal:fecha_inicio',
            'motivo'       => 'required|string|max:500',
        ]);

        $inicio = \Carbon\Carbon::parse($validated['fecha_inicio']);
        $fin    = \Carbon\Carbon::parse($validated['fecha_fin']);

        $validated['dias_solicitados'] = $inicio->diffInDays($fin) + 1;
        $validated['solicitado_por']   = auth()->user()->id_usuario;
        $validated['estatus']          = 'pendiente';

        $permiso = Permiso::create($validated);

        return redirect()->route('ADM.Permisos.show', $permiso)
            ->with('success', 'Solicitud de permiso registrada correctamente.');
    }

    public function show(Permiso $permiso)
    {
        $permiso->load(['personal', 'solicitadoPor', 'aprobadoPor']);
        return view('modulos.adm.permisos.show', compact('permiso'));
    }

    public function aprobar(Request $request, Permiso $permiso)
    {
        if ($permiso->estatus !== 'pendiente') {
            return back()->with('error', 'Este permiso ya fue procesado.');
        }

        $permiso->update([
            'estatus'      => 'aprobado',
            'aprobado_por' => auth()->user()->id_usuario,
            'aprobado_en'  => now(),
        ]);

        return redirect()->route('ADM.Permisos.show', $permiso)
            ->with('success', 'Permiso aprobado correctamente.');
    }

    public function rechazar(Request $request, Permiso $permiso)
    {
        if ($permiso->estatus !== 'pendiente') {
            return back()->with('error', 'Este permiso ya fue procesado.');
        }

        $request->validate([
            'nota_rechazo' => 'required|string|max:300',
        ]);

        $permiso->update([
            'estatus'      => 'rechazado',
            'aprobado_por' => auth()->user()->id_usuario,
            'aprobado_en'  => now(),
            'nota_rechazo' => $request->input('nota_rechazo'),
        ]);

        return redirect()->route('ADM.Permisos.show', $permiso)
            ->with('success', 'Permiso rechazado.');
    }
}
