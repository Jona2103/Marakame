<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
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

        return view('management.users.index', compact('users', 'roleLabels'));
    }

    public function create()
    {
        $roleLabels = config('roles.labels');

        return view('management.users.create', compact('roleLabels'));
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
        $validated['status'] = 'active';

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    public function show(User $user)
    {
        return view('management.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roleLabels = config('roles.labels');

        return view('management.users.edit', compact('user', 'roleLabels'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'                 => 'required|string|max:255',
            'email'                => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'                 => 'required|in:' . implode(',', array_keys(config('roles.labels'))),
            'professional_license' => 'nullable|string|max:255',
            'specialty'            => 'nullable|string|max:255',
            'department'           => 'nullable|string|max:255',
            'phone'                => 'nullable|string|max:20',
            'status'               => 'required|in:active,inactive,suspended',
        ]);

        // Si se proporciona nueva contraseña
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $validated['password'] = Hash::make($request->input('password'));
        }

        $user->update($validated);

        return redirect()
            ->route('users.show', $user)
            ->with('success', 'Usuario actualizado.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario desactivado.');
    }
}
