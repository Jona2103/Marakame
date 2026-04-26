<?php

namespace App\Helpers;

class PermissionHelper
{
    /**
     * Verifica si un rol tiene acceso a un módulo con el nivel indicado.
     *
     * @param string $nivel 'read' acepta read o full; 'full' solo acepta full.
     */
    public static function can(string $rolClave, string $modulo, string $nivel = 'read'): bool
    {
        if ($rolClave === '') {
            return false;
        }

        $roles = config('roles.roles', []);

        if (! isset($roles[$rolClave])) {
            return false;
        }

        $access = $roles[$rolClave]['modules'][$modulo] ?? 'none';

        if ($access === 'none') {
            return false;
        }

        if ($nivel === 'full') {
            return $access === 'full';
        }

        // nivel 'read': acepta 'read' o 'full'
        return in_array($access, ['read', 'full'], true);
    }

    /**
     * Retorna los keys de sección del sidebar visibles para un rol.
     */
    public static function sidebarSections(string $rolClave): array
    {
        $sections = config('roles.sidebar_sections', []);
        $allowed  = [];

        foreach ($sections as $key => $roles) {
            if (in_array($rolClave, $roles, true)) {
                $allowed[] = $key;
            }
        }

        return $allowed;
    }

    /**
     * Retorna todos los roles definidos en el config (para selects en UI).
     */
    public static function allRoles(): array
    {
        return config('roles.roles', []);
    }
}
