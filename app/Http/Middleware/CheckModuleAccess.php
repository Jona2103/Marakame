<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    /**
     * Verifica acceso a un módulo con nivel específico (full/read).
     *
     * Uso en rutas:
     *   Route::middleware('module:clinical,full')->group(...)   // Requiere CRUD completo
     *   Route::middleware('module:clinical,read')->group(...)   // Requiere al menos lectura
     *   Route::middleware('module:clinical')->group(...)        // Default: read
     *
     * Niveles:
     *   'full' = El usuario necesita acceso CRUD completo
     *   'read' = El usuario necesita al menos acceso de lectura
     */
    public function handle(Request $request, Closure $next, string $module, string $level = 'read'): Response
    {
        $user = $request->user();
        $roles = config('roles.roles');

        if (!$user || !isset($roles[$user->role])) {
            abort(403, 'Rol no reconocido.');
        }

        $userModuleLevel = $roles[$user->role]['modules'][$module] ?? 'none';

        // Sin acceso al módulo
        if ($userModuleLevel === 'none') {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'No tiene acceso a este módulo.',
                ], 403);
            }
            abort(403, 'No tiene acceso a este módulo.');
        }

        // Requiere acceso full pero solo tiene read
        if ($level === 'full' && $userModuleLevel !== 'full') {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'No tiene permisos de escritura en este módulo.',
                ], 403);
            }
            abort(403, 'No tiene permisos de escritura en este módulo.');
        }

        return $next($request);
    }
}
