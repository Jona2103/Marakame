<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use App\Models\User;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index(Request $request)
    {
        $query = Personal::with('usuario');

        if ($area = $request->input('area')) {
            $query->where('area', $area);
        }

        $registros = $query->orderBy('apellido')->paginate(20);
        $areas = Personal::select('area')->distinct()->orderBy('area')->pluck('area');

        return view('modulos.adm.personal.index', compact('registros', 'areas'));
    }

    public function create()
    {
        $usadosIds = Personal::pluck('id_usuario');
        $usuarios = User::where('status', 'active')
            ->whereNotIn('id', $usadosIds)
            ->orderBy('name')
            ->get();

        $areas = ['Almacén', 'Clínico', 'Médico', 'Admisiones', 'Administración', 'Dirección'];
        $puestos = [
            'Director General',
            'Unidad de Transparencia',
            'Jefe Depto. Clínico',
            'Jefe Depto. Médico',
            'Jefe Depto. Admisiones',
            'Jefe Depto. Administración',
            'Oficina Recursos Materiales',
            'Terapeuta',
            'Médico',
            'Enfermera',
            'Nutrióloga',
            'Trabajadora Social',
            'Recepcionista',
            'Asesor',
        ];

        return view('modulos.adm.personal.create', compact('usuarios', 'areas', 'puestos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_usuario'    => 'required|exists:users,id|unique:personal,id_usuario',
            'nombre'        => 'required|string|max:100',
            'apellido'      => 'required|string|max:100',
            'area'          => 'required|string|max:100',
            'puesto'        => 'required|string|max:100',
            'telefono'      => 'nullable|string|max:15',
            'sueldo'        => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date',
            'rfc'           => 'required|string|max:13',
            'reg_pat_imss'  => 'nullable|string|max:20',
        ]);

        Personal::create($validated);

        return redirect()->route('ADM.Personal.index')
            ->with('success', "Registro de personal creado para {$validated['nombre']} {$validated['apellido']}.");
    }

    public function show(Personal $personal)
    {
        $personal->load('usuario');

        return view('modulos.adm.personal.show', compact('personal'));
    }

    public function edit(Personal $personal)
    {
        $personal->load('usuario');

        $areas = ['Almacén', 'Clínico', 'Médico', 'Admisiones', 'Administración', 'Dirección'];
        $puestos = [
            'Director General',
            'Unidad de Transparencia',
            'Jefe Depto. Clínico',
            'Jefe Depto. Médico',
            'Jefe Depto. Admisiones',
            'Jefe Depto. Administración',
            'Oficina Recursos Materiales',
            'Terapeuta',
            'Médico',
            'Enfermera',
            'Nutrióloga',
            'Trabajadora Social',
            'Recepcionista',
            'Asesor',
        ];

        return view('modulos.adm.personal.edit', compact('personal', 'areas', 'puestos'));
    }

    public function update(Request $request, Personal $personal)
    {
        $validated = $request->validate([
            'nombre'        => 'required|string|max:100',
            'apellido'      => 'required|string|max:100',
            'area'          => 'required|string|max:100',
            'puesto'        => 'required|string|max:100',
            'telefono'      => 'nullable|string|max:15',
            'sueldo'        => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date',
            'rfc'           => 'required|string|max:13',
            'reg_pat_imss'  => 'nullable|string|max:20',
        ]);

        $personal->update($validated);

        return redirect()->route('ADM.Personal.show', $personal)
            ->with('success', 'Datos de personal actualizados.');
    }

    public function destroy(Personal $personal)
    {
        $personal->delete();

        return redirect()->route('ADM.Personal.index')
            ->with('success', 'Registro de personal eliminado.');
    }
}
