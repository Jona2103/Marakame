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
        $query = User::query();

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(15);
        $roleLabels = config('roles.labels');

        return view('modulos.dir.usuarios.index', compact('users', 'roleLabels'));
    }

    public function create()
    {
        $roleLabels = config('roles.labels');

        return view('modulos.dir.usuarios.create', compact('roleLabels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'email'                => 'required|email|unique:users,email',
            'password'             => 'required|string|min:8|confirmed',
            'role'                 => 'required|in:' . implode(',', array_keys(config('roles.labels'))),
            'professional_license' => 'nullable|string|max:255',
            'specialty'            => 'nullable|string|max:255',
            'department'           => 'nullable|string|max:255',
            'phone'                => 'nullable|string|max:20',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status']   = 'active';

        User::create($validated);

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
        $roleLabels = config('roles.labels');

        return view('modulos.dir.usuarios.edit', ['user' => $usuario, 'roleLabels' => $roleLabels]);
    }

    public function update(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'email'                => ['required', 'email', Rule::unique('users')->ignore($usuario->id)],
            'role'                 => 'required|in:' . implode(',', array_keys(config('roles.labels'))),
            'professional_license' => 'nullable|string|max:255',
            'specialty'            => 'nullable|string|max:255',
            'department'           => 'nullable|string|max:255',
            'phone'                => 'nullable|string|max:20',
            'status'               => 'required|in:active,inactive,suspended',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $validated['password'] = Hash::make($request->input('password'));
        }

        $usuario->update($validated);

        return redirect()
            ->route('DIR.Usuarios.show', $usuario)
            ->with('success', 'Usuario actualizado.');
    }

    public function destroy(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $usuario->delete();

        return redirect()
            ->route('DIR.Usuarios.index')
            ->with('success', 'Usuario desactivado.');
    }
}
