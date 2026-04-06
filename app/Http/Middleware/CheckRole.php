<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Verifica que el usuario autenticado tenga uno de los roles permitidos.
     *
     * Uso en rutas:
     *   Route::middleware('role:doctor,nurse')->group(function() { ... });
     *   Route::middleware('role:director')->get('/admin', ...);
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'No autorizado para este módulo.',
                ], 403);
            }

            abort(403, 'No tiene permisos para acceder a este módulo.');
        }

        return $next($request);
    }
}
