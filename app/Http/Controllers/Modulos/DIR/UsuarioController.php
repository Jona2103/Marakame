<?php

namespace App\Http\Controllers\Modulos\DIR;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('personal');

        if ($role = $request->input('role')) {
            // Note: Since role is dynamic based on personal.puesto, filtering by role requires whereHas
            $query->whereHas('personal', function ($q) use ($role) {
                // Approximate reverse mapping or just query where puesto is not null
                // To keep it simple, we can filter in memory or map role to puestos
                $q->where('puesto', $role); // simplified, assuming input role matches puesto roughly
            });
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('personal', function ($qPersonal) use ($search) {
                    $qPersonal->where('nombre', 'like', "%{$search}%")
                              ->orWhere('apellido', 'like', "%{$search}%");
                })->orWhere('correo', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15);
        $roleLabels = config('roles.labels');

        return view('modulos.dir.usuarios.index', compact('users', 'roleLabels'));
    }

    public function create()
    {
        abort_if(auth()->user()->role === 'director', 403, 'No tienes permiso para esta acción. El rol Director General solo puede aprobar documentos y consultar registros.');

        $roleLabels = config('roles.labels');

        return view('modulos.dir.usuarios.create', compact('roleLabels'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->role === 'director', 403, 'No tienes permiso para esta acción. El rol Director General solo puede aprobar documentos y consultar registros.');
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'email'                => 'required|email|unique:usuarios,correo',
            'password'             => 'required|string|min:8|confirmed',
            'role'                 => 'required|string',
            'phone'                => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'correo'   => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        \App\Models\Personal::create([
            'id_usuario' => $user->id_usuario,
            'nombre'     => $validated['name'],
            'apellido'   => '',
            'id_area'    => 1, // Default area or from request
            'puesto'     => $validated['role'],
            'rol_clave'  => $validated['role'],
            'telefono'   => $validated['phone'],
        ]);

        return redirect()
            ->route('DIR.Usuarios.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    public function show(User $usuario)
    {
        return view('modulos.dir.usuarios.show', ['user' => $usuario]);
    }

    public function edit(User $usuario)
    {
        abort_if(auth()->user()->role === 'director', 403, 'No tienes permiso para esta acción. El rol Director General solo puede aprobar documentos y consultar registros.');

        $roleLabels = config('roles.labels');

        return view('modulos.dir.usuarios.edit', ['user' => $usuario, 'roleLabels' => $roleLabels]);
    }

    public function update(Request $request, User $usuario)
    {
        abort_if(auth()->user()->role === 'director', 403, 'No tienes permiso para esta acción. El rol Director General solo puede aprobar documentos y consultar registros.');
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'email'                => ['required', 'email', Rule::unique('usuarios', 'correo')->ignore($usuario->id_usuario, 'id_usuario')],
            'role'                 => 'required|string',
            'phone'                => 'nullable|string|max:20',
        ]);

        $usuario->update([
            'correo' => $validated['email']
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $usuario->update(['password' => Hash::make($request->input('password'))]);
        }

        if ($usuario->personal) {
            $usuario->personal->update([
                'nombre'    => $validated['name'],
                'puesto'    => $validated['role'],
                'rol_clave' => $validated['role'],
                'telefono'  => $validated['phone'],
            ]);
        }

        return redirect()
            ->route('DIR.Usuarios.show', $usuario)
            ->with('success', 'Usuario actualizado.');
    }

    public function destroy(User $usuario)
    {
        abort_if(auth()->user()->role === 'director', 403, 'No tienes permiso para esta acción. El rol Director General solo puede aprobar documentos y consultar registros.');

        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $usuario->delete();

        return redirect()
            ->route('DIR.Usuarios.index')
            ->with('success', 'Usuario desactivado.');
    }
}
