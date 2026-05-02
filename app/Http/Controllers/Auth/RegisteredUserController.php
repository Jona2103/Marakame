<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Personal;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.login', ['initialMode' => 'register']);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:usuarios,correo'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'correo' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Personal::create([
            'id_usuario' => $user->id_usuario,
            'nombre' => $request->name,
            'apellido' => '',
            'id_area' => 4, // Default ID for Admisiones/Reception
            'puesto' => 'receptionist', // Default role for self-registration
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route($user->homeRoute(), absolute: false));
    }
}
