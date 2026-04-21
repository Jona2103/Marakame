<?php

/*
|--------------------------------------------------------------------------
| MK-Clinical — Roles & Permissions Configuration
|--------------------------------------------------------------------------
| Definición centralizada de roles, permisos por módulo, y visibilidad
| del sidebar. Este archivo es la fuente de verdad para todo el RBAC.
|
| Niveles de acceso:
|   'full' = CRUD completo (crear, leer, editar, eliminar)
|   'read' = Solo lectura (ver datos, no modificar)
|   'none' = Sin acceso (no ve el módulo)
*/

return [

    /*
    |--------------------------------------------------------------
    | Roles del Sistema
    |--------------------------------------------------------------
    */
    'roles' => [
        'director' => [
            'label'   => 'Director General',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'full', 'medical' => 'full',
                'warehouse'  => 'full', 'finance'  => 'full', 'legal'   => 'full',
                'management' => 'full', 'docs'     => 'full',
            ],
        ],
        'doctor' => [
            'label'   => 'Médico Psiquiatra',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'full', 'medical' => 'full',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
            ],
        ],
        'psychologist' => [
            'label'   => 'Psicóloga Clínica',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'full', 'medical' => 'read',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
            ],
        ],
        'nurse' => [
            'label'   => 'Enfermería',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'read', 'medical' => 'full',
                'warehouse'  => 'read', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
            ],
        ],
        'social_worker' => [
            'label'   => 'Trabajo Social',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'read', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'read', 'legal'   => 'full',
                'management' => 'none', 'docs'     => 'read',
            ],
        ],
        'nutritionist' => [
            'label'   => 'Nutrición',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'none', 'medical' => 'full',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
            ],
        ],
        'receptionist' => [
            'label'   => 'Recepcionista',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'read', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'none',
            ],
        ],
        'finance' => [
            'label'   => 'Finanzas',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'full', 'finance'  => 'full', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'none',
            ],
        ],
        'legal' => [
            'label'   => 'Jurídica',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'full',
                'management' => 'none', 'docs'     => 'read',
            ],
        ],
        'admin' => [
            'label'   => 'Administrador Sistema',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'read', 'medical' => 'read',
                'warehouse'  => 'read', 'finance'  => 'read', 'legal'   => 'read',
                'management' => 'full', 'docs'     => 'read',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------
    | Sidebar Visibility por Rol
    |--------------------------------------------------------------
    | Controla qué secciones del sidebar ve cada rol.
    | Se usa en el layout Blade para mostrar/ocultar secciones.
    */
    'sidebar_sections' => [
        'principal'   => ['director', 'doctor', 'psychologist', 'nurse', 'social_worker', 'nutritionist', 'receptionist', 'finance', 'legal', 'admin'],
        'admisiones'  => ['director', 'social_worker', 'receptionist'],
        'clinica'     => ['director', 'doctor', 'psychologist', 'nurse', 'social_worker'],
        'medico'      => ['director', 'doctor', 'nurse', 'nutritionist'],
        'almacen'     => ['director', 'finance'],
        'finanzas'    => ['director', 'finance', 'social_worker'],
        'juridica'    => ['director', 'legal', 'social_worker'],
        'direccion'   => ['director', 'admin'],
        'docs'        => ['director', 'doctor', 'psychologist', 'nurse', 'nutritionist'],
    ],

    /*
    |--------------------------------------------------------------
    | Role Labels (para UI)
    |--------------------------------------------------------------
    | Mapeo rápido de role => label para display en badges, selects, etc.
    */
    'labels' => [
        'director'      => 'Director General',
        'doctor'        => 'Médico Psiquiatra',
        'psychologist'  => 'Psicóloga Clínica',
        'nurse'         => 'Enfermería',
        'social_worker' => 'Trabajo Social',
        'nutritionist'  => 'Nutrición',
        'receptionist'  => 'Recepcionista',
        'finance'       => 'Finanzas',
        'legal'         => 'Jurídica',
        'admin'         => 'Administrador',
    ],

    /*
    |--------------------------------------------------------------
    | Sidebar Menu Items
    |--------------------------------------------------------------
    | Definición completa de cada ítem de navegación del sidebar.
    | Cada grupo tiene un 'key' que corresponde a sidebar_sections.
    | El sidebar recorre estos ítems y solo muestra los permitidos.
    |
    | icon: nombre del archivo de imagen en public/images/sidebar/
    */
    'sidebar_menu' => [
        [
            'key'   => 'principal',
            'items' => [
                ['label' => 'Inicio', 'route' => 'dashboard', 'icon' => 'icon-dashboard.png', 'prefix' => 'dashboard'],
            ],
        ],
        [
            'key'   => 'admisiones',
            'items' => [
                ['label' => 'Pacientes',  'route' => 'ADS.Pacientes.index',  'icon' => 'icon-pacientes.png',  'prefix' => 'ADS.Pacientes'],
                ['label' => 'Admisiones', 'route' => 'ADS.Admisiones.index', 'icon' => 'icon-admisiones.png', 'prefix' => 'ADS.Admisiones'],
                ['label' => 'Citas',      'route' => 'ADS.Citas.index',      'icon' => 'icon-citas.png',      'prefix' => 'ADS.Citas'],
            ],
        ],
        [
            'key'   => 'clinica',
            'items' => [
                ['label' => 'Sesiones',           'route' => 'CLI.Sesiones.index', 'icon' => 'icon-clinica.png',    'prefix' => 'CLI.Sesiones'],
                ['label' => 'Planes Tratamiento', 'route' => 'CLI.Planes.index',   'icon' => 'icon-valoracion.png', 'prefix' => 'CLI.Planes'],
                ['label' => 'Notas Evolución',    'route' => 'CLI.Notas.index',    'icon' => 'icon-documentos.png', 'prefix' => 'CLI.Notas'],
            ],
        ],
        [
            'key'   => 'medico',
            'items' => [
                ['label' => 'Signos Vitales', 'route' => 'MED.SignosVitales.index', 'icon' => 'icon-medico.png', 'prefix' => 'MED.SignosVitales'],
            ],
        ],
        [
            'key'   => 'finanzas',
            'items' => [
                ['label' => 'Recibos', 'route' => 'ADM.Recibos.index', 'icon' => 'icon-finanzas.png', 'prefix' => 'ADM.Recibos'],
            ],
        ],
        [
            'key'   => 'direccion',
            'items' => [
                ['label' => 'Usuarios', 'route' => 'DIR.Usuarios.index', 'icon' => 'icon-direccion.png', 'prefix' => 'DIR.Usuarios'],
            ],
        ],
    ],

];
