<?php

namespace App\Http\Middleware;

use App\Helpers\PermissionHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModulePermission
{
    /**
     * Verifica acceso a un módulo usando rol_clave de la tabla personal.
     *
     * Uso en rutas:
     *   Route::middleware('permission:clinical,full')->group(...)
     *   Route::middleware('permission:admissions,read')->group(...)
     *   Route::middleware('permission:finance')->group(...)   // default: read
     */
    public function handle(Request $request, Closure $next, string $modulo, string $nivel = 'read'): Response
    {
        $user    = $request->user();
        $rolClave = $user?->personal?->rol_clave ?? $user?->role ?? '';

        if (! $user) {
            abort(403, 'Sin acceso a este módulo.');
        }

        if (! PermissionHelper::can($rolClave, $modulo, $nivel)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Sin acceso a este módulo.'], 403);
            }
            abort(403, 'Sin acceso a este módulo.');
        }

        return $next($request);
    }
}
