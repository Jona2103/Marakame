<?php

namespace App\Http\Controllers\Modulos\ADM;

use App\Http\Controllers\Controller;
use App\Models\Personal;
use App\Models\User;
use App\Models\Area;
use Illuminate\Http\Request;

class PersonalController extends Controller
{
    public function index(Request $request)
    {
        $query = Personal::with(['usuario', 'areaRelation']);

        if ($search = $request->input('search')) {
            $rolesCoincidentes = [];
            foreach (config('roles.labels', []) as $key => $label) {
                if (stripos($label, $search) !== false) {
                    $rolesCoincidentes[] = $key;
                }
            }

            $query->where(function ($q) use ($search, $rolesCoincidentes) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%");

                if (!empty($rolesCoincidentes)) {
                    $q->orWhereIn('puesto', $rolesCoincidentes)
                      ->orWhereIn('rol_clave', $rolesCoincidentes);
                }
            });
        }

        if ($id_area = $request->input('id_area')) {
            $query->where('id_area', $id_area);
        }

        $registros = $query->orderBy('apellido')->paginate(20)->withQueryString();
        $areas = Area::orderBy('nombre')->get();

        return view('modulos.adm.personal.index', compact('registros', 'areas'));
    }

    public function create()
    {
        $usadosIds = Personal::pluck('id_usuario');
        $usuarios = User::whereNotIn('id_usuario', $usadosIds)->get();

        $areas = Area::orderBy('nombre')->get();
        $puestos = config('roles.labels');

        return view('modulos.adm.personal.create', compact('usuarios', 'areas', 'puestos'));
    }

    public function store(Request $request)
    {
        $rules = [
            'crear_usuario' => 'nullable|boolean',
            'nombre'        => 'required|string|max:100',
            'apellido'      => 'required|string|max:100',
            'id_area'       => 'required|exists:areas,id',
            'puesto'        => 'required|string|in:' . implode(',', array_keys(config('roles.labels'))),
            'telefono'      => 'nullable|digits:10',
            'sueldo'        => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date|before_or_equal:today',
            'rfc'                => 'nullable|string|size:13',
            'reg_pat_imss'       => 'nullable|digits:11',
            'cedula_profesional' => 'nullable|string|max:30',
            'activo'             => 'nullable|boolean',
        ];

        if ($request->boolean('crear_usuario')) {
            $rules['correo'] = 'required|email|unique:usuarios,correo';
            $rules['password'] = 'required|string|min:6';
        }

        $validated = $request->validate($rules);
        $validated['activo']    = $request->boolean('activo', true);
        $validated['rol_clave'] = $validated['puesto'];

        if ($request->boolean('crear_usuario')) {
            $user = User::create([
                'correo' => $validated['correo'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            ]);
            $validated['id_usuario'] = $user->id_usuario;
        }

        Personal::create($validated);

        return redirect()->route('ADM.Personal.index')
            ->with('success', "Registro de personal creado para {$validated['nombre']} {$validated['apellido']}.");
    }

    public function show(Personal $personal)
    {
        $personal->load(['usuario', 'areaRelation']);

        return view('modulos.adm.personal.show', compact('personal'));
    }

    public function edit(Personal $personal)
    {
        $personal->load(['usuario', 'areaRelation']);

        $areas = Area::orderBy('nombre')->get();
        $puestos = config('roles.labels');

        return view('modulos.adm.personal.edit', compact('personal', 'areas', 'puestos'));
    }

    public function update(Request $request, Personal $personal)
    {
        $validated = $request->validate([
            'nombre'        => 'required|string|max:100',
            'apellido'      => 'required|string|max:100',
            'id_area'       => 'required|exists:areas,id',
            'puesto'        => 'required|string|in:' . implode(',', array_keys(config('roles.labels'))),
            'telefono'      => 'nullable|digits:10',
            'sueldo'        => 'required|numeric|min:0',
            'fecha_ingreso' => 'required|date|before_or_equal:today',
            'rfc'                => 'nullable|string|size:13',
            'reg_pat_imss'       => 'nullable|digits:11',
            'cedula_profesional' => 'nullable|string|max:30',
            'activo'             => 'nullable|boolean',
        ]);

        $validated['activo']    = $request->boolean('activo', false);
        $validated['rol_clave'] = $validated['puesto'];

        $personal->update($validated);

        return redirect()->route('ADM.Personal.show', $personal)
            ->with('success', 'Datos de personal actualizados.');
    }

    public function baja(Request $request, Personal $personal)
    {
        $request->validate([
            'motivo_baja' => 'required|string|max:500',
            'fecha_baja'  => 'required|date',
        ]);

        $personal->update(['activo' => false]);

        if ($personal->id_usuario) {
            User::where('id_usuario', $personal->id_usuario)->update(['activo' => false]);
        }

        return redirect()->route('ADM.Personal.show', $personal)
            ->with('success', "Baja registrada para {$personal->nombre} {$personal->apellido}.");
    }
}
