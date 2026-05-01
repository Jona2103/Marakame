<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Landing general: solo muestra los accesos permitidos para el rol.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $sidebarSections = config('roles.sidebar_sections', []);
        $sidebarMenu = config('roles.sidebar_menu', []);

        $rolClave = $user->personal?->rol_clave ?? $user->role ?? 'guest';

        $availableModules = collect($sidebarMenu)
            ->filter(fn (array $group) => in_array($rolClave, $sidebarSections[$group['key']] ?? [], true))
            ->flatMap(function (array $group) use ($user) {
                return collect($group['items'])->map(function (array $item) use ($user) {
                    $routeName = $item['route'] === 'dashboard'
                        ? $user->homeRoute()
                        : $item['route'];

                    return [
                        ...$item,
                        'route_name' => $routeName,
                    ];
                });
            })
            ->unique('route_name')
            ->values();

        return view('dashboard', compact('user', 'availableModules'));
    }
}
