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
                'admissions' => 'read', 'clinical' => 'read', 'medical' => 'read',
                'warehouse'  => 'read', 'finance'  => 'read', 'legal'   => 'none',
                'management' => 'read', 'docs'     => 'read',
                'purchases'  => 'read', 'treasury' => 'read', 'hr'      => 'read',
                'statistics' => 'read',
            ],
        ],
        'doctor' => [
            'label'   => 'Médico Psiquiatra',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'full', 'medical' => 'full',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'psicologo' => [
            'label'   => 'Psicóloga Clínica',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'full', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'nurse' => [
            'label'   => 'Enfermería',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'read', 'medical' => 'full',
                'warehouse'  => 'read', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'social_worker' => [
            'label'   => 'Trabajo Social',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'none',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'nutritionist' => [
            'label'   => 'Nutrición',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'none', 'medical' => 'full',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'full',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'receptionist' => [
            'label'   => 'Recepcionista',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'none',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'finance' => [
            'label'   => 'Recursos Financieros',
            'modules' => [
                'admissions' => 'read', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'read', 'finance'  => 'full', 'legal'   => 'none',
                'management' => 'none', 'docs'     => 'none',
                'purchases'  => 'full', 'treasury' => 'full', 'hr'      => 'read',
                'statistics' => 'none',
            ],
        ],
        'legal' => [
            'label'   => 'Jurídica',
            'modules' => [
                'admissions' => 'none', 'clinical' => 'none', 'medical' => 'none',
                'warehouse'  => 'none', 'finance'  => 'none', 'legal'   => 'full',
                'management' => 'none', 'docs'     => 'read',
                'purchases'  => 'none', 'treasury' => 'none', 'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'admin' => [
            'label'   => 'Administrador Sistema',
            'modules' => [
                'admissions' => 'full', 'clinical' => 'full', 'medical' => 'full',
                'warehouse'  => 'full', 'finance'  => 'full', 'legal'   => 'full',
                'management' => 'full', 'docs'     => 'full',
                'purchases'  => 'full', 'treasury' => 'full', 'hr'      => 'full',
                'statistics' => 'full',
            ],
        ],

        // ── Roles nuevos (estructura real del instituto) ────────────

        'jefe_clinico' => [
            'label'   => 'Jefe Clínico',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'full',  'medical' => 'read',
                'warehouse'  => 'full',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'consejero_asignado' => [
            'label'   => 'Consejero Asignado',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'full',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'coterapeuta' => [
            'label'   => 'Coterapeuta',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'full',  'medical' => 'null',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'terapeuta_post' => [
            'label'   => 'Terapeuta Post-Tratamiento',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'full',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'encargada_familia' => [
            'label'   => 'Encargada de Familia',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'read',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'terapeuta_grupo' => [
            'label'   => 'Terapeuta de Grupo',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'full',  'medical' => 'read',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'jefe_medico' => [
            'label'   => 'Jefe de Depto Médico',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'read',  'medical' => 'full',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'medico' => [
            'label'   => 'Médico',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'full',  'medical' => 'full',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'nutriologo' => [
            'label'   => 'Nutriólogo',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'full',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'enfermero' => [
            'label'   => 'Enfermero',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'read',  'medical' => 'full',
                'warehouse'  => 'read',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'jefa_admisiones' => [
            'label'   => 'Jefa de Admisiones',
            'modules' => [
                'admissions' => 'full',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'none',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'full',
            ],
        ],
        'asesora' => [
            'label'   => 'Asesora',
            'modules' => [
                'admissions' => 'full',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'none',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'encargada_prevencion' => [
            'label'   => 'Encargada de Prevención',
            'modules' => [
                'admissions' => 'read',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'read',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'recepcion' => [
            'label'   => 'Recepción',
            'modules' => [
                'admissions' => 'full',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'none',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'director_admin' => [
            'label'   => 'Director General (Admin)',
            'modules' => [
                'admissions' => 'full',  'clinical' => 'full',  'medical' => 'full',
                'warehouse'  => 'full',  'finance'  => 'full',  'legal'   => 'full',
                'management' => 'full',  'docs'     => 'full',
                'purchases'  => 'full',  'treasury' => 'full',  'hr'      => 'full',
                'statistics' => 'full',
            ],
        ],
        'jefa_administracion' => [
            'label'   => 'Jefa de Depto Administración',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'full',  'finance'  => 'full',  'legal'   => 'none',
                'management' => 'full',  'docs'     => 'none',
                'purchases'  => 'full',  'treasury' => 'read',  'hr'      => 'full',
                'statistics' => 'none',
            ],
        ],
        'asistente_contable' => [
            'label'   => 'Asistente Contable',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'read',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'none',
                'purchases'  => 'read',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'asistente_direccion' => [
            'label'   => 'Asistente de Dirección',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'read',  'docs'     => 'read',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'chofer_direccion' => [
            'label'   => 'Chofer de Dirección',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'none',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'encargada_rh' => [
            'label'   => 'Encargada de Recursos Humanos',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'read',  'legal'   => 'none',
                'management' => 'read',  'docs'     => 'none',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'full',
                'statistics' => 'none',
            ],
        ],
        'encargada_materiales' => [
            'label'   => 'Encargada de Recursos Materiales',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'full',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'none',
                'purchases'  => 'full',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'unidad_juridica' => [
            'label'   => 'Titular Unidad Jurídica',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'full',
                'management' => 'none',  'docs'     => 'full',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'unidad_transparencia' => [
            'label'   => 'Titular Unidad Transparencia',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'read',
                'management' => 'read',  'docs'     => 'read',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
        'encargado_difusion' => [
            'label'   => 'Encargado de Difusión',
            'modules' => [
                'admissions' => 'none',  'clinical' => 'none',  'medical' => 'none',
                'warehouse'  => 'none',  'finance'  => 'none',  'legal'   => 'none',
                'management' => 'none',  'docs'     => 'read',
                'purchases'  => 'none',  'treasury' => 'none',  'hr'      => 'none',
                'statistics' => 'none',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------
    | Sidebar Visibility por Rol
    |--------------------------------------------------------------
    */
    'sidebar_sections' => [
        'principal' => [
            'director', 'doctor', 'psychologist', 'nurse', 'social_worker', 'nutritionist',
            'receptionist', 'finance', 'legal', 'admin',
            'jefe_clinico', 'consejero_asignado', 'coterapeuta', 'terapeuta_post',
            'encargada_familia', 'terapeuta_grupo', 'jefe_medico', 'medico',
            'nutriologo', 'enfermero', 'jefa_admisiones', 'asesora',
            'encargada_prevencion', 'recepcion', 'director_admin', 'jefa_administracion',
            'asistente_contable', 'asistente_direccion', 'chofer_direccion', 'encargada_rh',
            'encargada_materiales', 'unidad_juridica', 'unidad_transparencia',
            'encargado_difusion',
        ],
        'admisiones' => [
            'director', 'social_worker', 'receptionist',
            'encargada_familia', 'jefa_admisiones',
            'asesora', 'encargada_prevencion', 'recepcion', 'director_admin',
        ],
        'egresos' => [
            'director', 'jefa_admisiones', 'asesora', 'social_worker',
            'director_admin', 'jefa_administracion',
        ],
        'estadisticas' => [
            'jefa_admisiones', 'director', 'director_admin',
        ],
        'clinica' => [
            'director', 'doctor', 'psicologo', 'nurse',
            'jefe_clinico', 'consejero_asignado', 'coterapeuta', 'terapeuta_post', 'terapeuta_grupo',
            'encargada_familia', 'jefe_medico', 'medico',
            'enfermero', 'director_admin',
        ],
        'medico' => [
            'director', 'doctor', 'nurse', 'nutritionist',
            'jefe_medico', 'medico', 'nutriologo', 'enfermero',
            'director_admin',
        ],
        'finanzas' => [
            'director', 'finance',
            'director_admin', 'jefa_administracion', 'asistente_contable',
        ],
        'recursos_materiales' => [
            'director', 'finance', 'director_admin', 'jefa_administracion',
            'asistente_contable', 'encargada_materiales',
        ],
        'almacen' => [
            'director', 'finance',
            'enfermero', 'director_admin', 'jefa_administracion', 'encargada_materiales',
        ],
        'tesoreria' => [
            'director', 'finance',
            'director_admin', 'jefa_administracion',
        ],
        'rrhh' => [
            'director', 'finance',
            'director_admin', 'jefa_administracion', 'encargada_rh',
        ],
        'juridica' => [
            'director', 'legal',
            'unidad_juridica', 'unidad_transparencia', 'director_admin',
        ],
        'direccion' => [
            'director', 'admin',
            'director_admin', 'jefa_administracion', 'asistente_direccion',
            'encargada_rh', 'unidad_transparencia',
        ],
        'docs' => [
            'director', 'doctor', 'psychologist', 'nurse', 'nutritionist',
            'jefe_clinico', 'encargada_familia', 'jefe_medico', 'medico',
            'nutriologo', 'enfermero', 'encargada_prevencion',
            'unidad_juridica', 'unidad_transparencia', 'asistente_direccion',
            'director_admin', 'encargado_difusion',
        ],
        'agenda_clinica'        => ['jefe_clinico', 'consejero_asignado', 'coterapeuta', 'terapeuta_post', 'terapeuta_grupo'],
        'inventario_pertenencias' => ['consejero_asignado'],

        // Requisiciones unificadas — visible para CUALQUIER usuario autenticado
        'requisiciones_global' => [
            'director', 'doctor', 'psychologist', 'nurse', 'social_worker', 'nutritionist',
            'receptionist', 'finance', 'legal', 'admin',
            'jefe_clinico', 'consejero_asignado', 'coterapeuta', 'terapeuta_post',
            'encargada_familia', 'terapeuta_grupo', 'psicologo',
            'jefe_medico', 'medico', 'nutriologo', 'enfermero',
            'jefa_admisiones', 'asesora', 'encargada_prevencion', 'recepcion',
            'director_admin', 'jefa_administracion', 'asistente_contable',
            'asistente_direccion', 'chofer_direccion', 'encargada_rh',
            'encargada_materiales', 'unidad_juridica', 'unidad_transparencia',
            'encargado_difusion',
        ],

        // Incidencias del personal — accesible para cada jefe de área
        'incidencias_cli' => ['jefe_clinico'],
        'incidencias_med' => ['jefe_medico'],
        'incidencias_ads' => ['jefa_admisiones'],
    ],

    /*
    |--------------------------------------------------------------
    | Role Labels (para UI)
    |--------------------------------------------------------------
    */
    'labels' => [
        'director'             => 'Director General',
        'doctor'               => 'Médico',
        'psychologist'         => 'Psicóloga Clínica',
        'nurse'                => 'Enfermería',
        'social_worker'        => 'Trabajo Social',
        'nutritionist'         => 'Nutrición',
        'receptionist'         => 'Recepcionista',
        'finance'              => 'Recursos Financieros',
        'legal'                => 'Jurídica',
        'admin'                => 'Administrador',
        // nuevos
        'jefe_clinico'         => 'Jefe Clínico',
        'consejero_asignado'   => 'Consejero Asignado',
        'coterapeuta'          => 'Coterapeuta',
        'terapeuta_post'       => 'Terapeuta Post-Tratamiento',
        'encargada_familia'    => 'Encargada de Familia',
        'terapeuta_grupo'      => 'Terapeuta de Grupo',
        'jefe_medico'          => 'Jefe de Depto Médico',
        'medico'               => 'Médico',
        'nutriologo'           => 'Nutriólogo',
        'enfermero'            => 'Enfermero',
        'jefa_admisiones'      => 'Jefa de Admisiones',
        'asesora'              => 'Asesora',
        'encargada_prevencion' => 'Encargada de Prevención',
        'recepcion'            => 'Recepción',
        'director_admin'       => 'Director General (Admin)',
        'jefa_administracion'  => 'Jefa de Depto Administración',
        'asistente_contable'   => 'Asistente Contable',
        'asistente_direccion'  => 'Asistente de Dirección',
        'encargada_rh'         => 'Encargada de RH',
        'encargada_materiales' => 'Encargada de Recursos Materiales',
        'unidad_juridica'      => 'Titular Unidad Jurídica',
        'unidad_transparencia' => 'Titular Unidad Transparencia',
        'encargado_difusion'   => 'Encargado de Difusión',
        'chofer_direccion'     => 'Chofer de Dirección',
    ],

    /*
    |--------------------------------------------------------------
    | Sidebar Menu Items
    |--------------------------------------------------------------
    | 'exclude_roles' => [...] oculta el item a esos roles aunque
    | tengan acceso a la sección. Útil para restricciones dentro
    | de una misma sección sin crear sub-secciones.
    |--------------------------------------------------------------
    */
    'sidebar_menu' => [
        [
            'key'   => 'principal',
            'items' => [
                ['label' => 'Inicio', 'route' => 'dashboard', 'icon' => 'icon-dashboard.png', 'prefix' => 'dashboard',
                 'exclude_roles' => ['receptionist', 'recepcion', 'asesora', 'social_worker']],
            ],
        ],
        [
            'key'   => 'admisiones',
            'items' => [
                ['label' => 'Admisiones',    'route' => 'ADS.Admisiones.index',    'icon' => 'icon-admisiones.png', 'prefix' => 'ADS.Admisiones',
                 'exclude_roles' => ['receptionist', 'recepcion']],
                ['label' => 'Citas',         'route' => 'ADS.Citas.index',         'icon' => 'icon-citas.png',      'prefix' => 'ADS.Citas'],
            ],
        ],
        [
            'key'   => 'egresos',
            'items' => [
                ['label' => 'Egresos',       'route' => 'ADS.Egresos.index',       'icon' => 'icon-admisiones.png', 'prefix' => 'ADS.Egresos'],
            ],
        ],
        [
            'key'   => 'estadisticas',
            'items' => [
                ['label' => 'Estadísticas',  'route' => 'ADS.Estadisticas.index',  'icon' => 'icon-dashboard.png',   'prefix' => 'ADS.Estadisticas'],
                ['label' => 'Avisos Pasados','route' => 'ADS.AvisosPasados.index', 'icon' => 'icon-documentos.png',  'prefix' => 'ADS.AvisosPasados'],
            ],
        ],
        [
            'key'   => 'clinica',
            'items' => [
                ['label' => 'Expediente Clínico', 'route' => 'CLI.Expedientes.index', 'icon' => 'icon-documentos.png', 'prefix' => 'CLI.Expedientes'],
                ['label' => 'Planes Tratamiento', 'route' => 'CLI.Planes.index',      'icon' => 'icon-valoracion.png', 'prefix' => 'CLI.Planes',
                 'exclude_roles' => ['jefe_clinico', 'consejero_asignado', 'coterapeuta', 'terapeuta_post', 'terapeuta_grupo', 'encargada_familia', 'psicologo']],
                ['label' => 'Notas Evolución',    'route' => 'CLI.Notas.index',       'icon' => 'icon-documentos.png', 'prefix' => 'CLI.Notas'],
            ],
        ],
        [
            'key'   => 'medico',
            'items' => [
                ['label' => 'Avisos Médicos',     'route' => 'MED.AvisosMedicos.index',         'icon' => 'icon-documentos.png',  'prefix' => 'MED.AvisosMedicos'],
                ['label' => 'Desintoxicación',    'route' => 'MED.Detox.index',                'icon' => 'icon-medico.png',      'prefix' => 'MED.Detox'],
                ['label' => 'Signos Vitales',     'route' => 'MED.SignosVitales.index',         'icon' => 'icon-medico.png',      'prefix' => 'MED.SignosVitales'],
                ['label' => 'Valoración Médica',  'route' => 'MED.ValoracionMedica.index',      'icon' => 'icon-valoracion.png',  'prefix' => 'MED.ValoracionMedica'],
                ['label' => 'Historia Clínica',   'route' => 'MED.HistoriaClinica.index',       'icon' => 'icon-documentos.png',  'prefix' => 'MED.HistoriaClinica'],
                ['label' => 'Nota de Evolución',  'route' => 'MED.NotaEvolucion.index',         'icon' => 'icon-documentos.png',  'prefix' => 'MED.NotaEvolucion'],
                ['label' => 'Medicamentos',       'route' => 'MED.MedicamentoControlado.index', 'icon' => 'icon-medico.png',      'prefix' => 'MED.MedicamentoControlado'],
                ['label' => 'Inventario Médico',  'route' => 'MED.InventarioMedico.index',      'icon' => 'icon-almacen.png',     'prefix' => 'MED.InventarioMedico'],
                ['label' => 'Referencias',        'route' => 'MED.ReferenciaMedica.index',      'icon' => 'icon-documentos.png',  'prefix' => 'MED.ReferenciaMedica'],
                ['label' => 'Atención Personal',  'route' => 'MED.AtencionPersonal.index',      'icon' => 'icon-medico.png',      'prefix' => 'MED.AtencionPersonal'],
            ],
        ],
        [
            'key'   => 'finanzas',
            'items' => [
                ['label' => 'Recibos',           'route' => 'ADM.Recibos.index',              'icon' => 'icon-finanzas.png',    'prefix' => 'ADM.Recibos'],
                ['label' => 'Factura Global',    'route' => 'ADM.FacturasGlobales.index',     'icon' => 'icon-finanzas.png',    'prefix' => 'ADM.FacturasGlobales'],
                ['label' => 'Conciliación',      'route' => 'ADM.Conciliacion.index',         'icon' => 'icon-finanzas.png',    'prefix' => 'ADM.Conciliacion'],
                ['label' => 'Cuadre de Ingresos','route' => 'ADM.CuadreIngresos.index',       'icon' => 'icon-finanzas.png',    'prefix' => 'ADM.CuadreIngresos'],
                ['label' => 'Pagarés',           'route' => 'ADM.Pagares.index',              'icon' => 'icon-documentos.png',  'prefix' => 'ADM.Pagares'],
                ['label' => 'Fin. y Jurídico',   'route' => 'ADM.FinancieroJuridico.controlarPagosAdeudos', 'icon' => 'icon-finanzas.png', 'prefix' => 'ADM.FinancieroJuridico'],
            ],
        ],
        [
            'key'   => 'recursos_materiales',
            'items' => [
                ['label' => 'Órdenes Compra',     'route' => 'ADM.OrdenesCompra.index',              'icon' => 'icon-documentos.png', 'prefix' => 'ADM.OrdenesCompra'],
                ['label' => 'Suministros',         'route' => 'ADM.Suministros.index',               'icon' => 'icon-almacen.png',    'prefix' => 'ADM.Suministros'],
                ['label' => 'Proveedores',         'route' => 'ADM.Proveedores.index',               'icon' => 'icon-documentos.png', 'prefix' => 'ADM.Proveedores'],
                ['label' => 'Autorizar Compra',    'route' => 'ADM.AutorizarCompra.index',           'icon' => 'icon-documentos.png', 'prefix' => 'ADM.AutorizarCompra'],
                ['label' => 'Validación CFDI',     'route' => 'ADM.ValidacionCfdi.index',            'icon' => 'icon-documentos.png', 'prefix' => 'ADM.ValidacionCfdi'],
                ['label' => 'Pagos Proveedores',   'route' => 'ADM.PagosProveedores.index',          'icon' => 'icon-finanzas.png',   'prefix' => 'ADM.PagosProveedores'],
                ['label' => 'Factura Proveedor',   'route' => 'ADM.FacturaProveedor.formulario',     'icon' => 'icon-documentos.png', 'prefix' => 'ADM.FacturaProveedor'],
                ['label' => 'Bitácora Compras',    'route' => 'ADM.BitacoraCompras.index',           'icon' => 'icon-documentos.png', 'prefix' => 'ADM.BitacoraCompras'],
                ['label' => 'Reporte Compras',     'route' => 'ADM.ReporteCompras.index',            'icon' => 'icon-documentos.png', 'prefix' => 'ADM.ReporteCompras'],
                ['label' => 'Partidas POA',        'route' => 'ADM.AdminPartidas.index',             'icon' => 'icon-documentos.png', 'prefix' => 'ADM.AdminPartidas'],
                ['label' => 'Transferencias Doc.', 'route' => 'ADM.ExportacionDatosContables.index', 'icon' => 'icon-finanzas.png',   'prefix' => 'ADM.ExportacionDatosContables'],
            ],
        ],
        [
            'key'   => 'almacen',
            'items' => [
                ['label' => 'Recepciones',     'route' => 'ADM.RecepcionesAlmacen.index',    'icon' => 'icon-almacen.png',    'prefix' => 'ADM.RecepcionesAlmacen'],
                ['label' => 'Inventario',      'route' => 'ADM.Inventario.index',            'icon' => 'icon-almacen.png',    'prefix' => 'ADM.Inventario'],
                ['label' => 'Salidas de Almacén', 'route' => 'ADM.TransferenciasProducto.index','icon' => 'icon-almacen.png',    'prefix' => 'ADM.TransferenciasProducto'],
            ],
        ],
        [
            'key'   => 'tesoreria',
            'items' => [
                ['label' => 'Transferencias', 'route' => 'ADM.TransferenciasBancarias.index', 'icon' => 'icon-finanzas.png', 'prefix' => 'ADM.TransferenciasBancarias'],
            ],
        ],
        [
            'key'   => 'rrhh',
            'items' => [
                ['label' => 'Nómina',       'route' => 'ADM.Nomina.index',       'icon' => 'icon-direccion.png',  'prefix' => 'ADM.Nomina'],
                ['label' => 'Personal',     'route' => 'ADM.Personal.index',     'icon' => 'icon-pacientes.png',  'prefix' => 'ADM.Personal'],
                ['label' => 'Incidencias',  'route' => 'ADM.Incidencias.index',  'icon' => 'icon-documentos.png', 'prefix' => 'ADM.Incidencias'],
                ['label' => 'Permisos',     'route' => 'ADM.Permisos.index',     'icon' => 'icon-documentos.png', 'prefix' => 'ADM.Permisos'],
            ],
        ],
        [
            'key'   => 'requisiciones_global',
            'items' => [
                ['label' => 'Requisiciones', 'route' => 'Requisiciones.index', 'icon' => 'icon-documentos.png', 'prefix' => 'Requisiciones'],
            ],
        ],
        [
            'key'   => 'agenda_clinica',
            'items' => [
                ['label' => 'Agendar actividades', 'route' => 'CLI.Agenda.index', 'icon' => 'icon-citas.png', 'prefix' => 'CLI.Agenda'],
            ],
        ],
        [
            'key'   => 'inventario_pertenencias',
            'items' => [
                ['label' => 'Inv. Pertenencias', 'route' => 'CLI.InventarioPertenencias.index', 'icon' => 'icon-documentos.png', 'prefix' => 'CLI.InventarioPertenencias'],
            ],
        ],
        [
            'key'   => 'incidencias_cli',
            'items' => [
                ['label' => 'Incidencias Personal', 'route' => 'CLI.Incidencias.index', 'icon' => 'icon-documentos.png', 'prefix' => 'CLI.Incidencias'],
            ],
        ],
        [
            'key'   => 'incidencias_med',
            'items' => [
                ['label' => 'Incidencias Personal', 'route' => 'MED.Incidencias.index', 'icon' => 'icon-documentos.png', 'prefix' => 'MED.Incidencias'],
            ],
        ],
        [
            'key'   => 'incidencias_ads',
            'items' => [
                ['label' => 'Incidencias Personal', 'route' => 'ADS.Incidencias.index', 'icon' => 'icon-documentos.png', 'prefix' => 'ADS.Incidencias'],
            ],
        ],
        [
            'key'   => 'juridica',
            'items' => [
                // Reservado para módulo jurídico futuro
            ],
        ],
        [
            'key'   => 'direccion',
            'items' => [
                ['label' => 'Dashboard',  'route' => 'DIR.dashboard',      'icon' => 'icon-dashboard.png', 'prefix' => 'DIR.dashboard'],
                ['label' => 'Usuarios',   'route' => 'DIR.Usuarios.index', 'icon' => 'icon-direccion.png', 'prefix' => 'DIR.Usuarios',
                 'exclude_roles' => ['asistente_direccion', 'encargada_rh', 'unidad_transparencia']],
                ['label' => 'Auditoría',  'route' => 'DIR.logs.index',     'icon' => 'icon-documentos.png', 'prefix' => 'DIR.logs',
                 'exclude_roles' => ['asistente_direccion', 'encargada_rh', 'unidad_transparencia']],
                ['label' => 'Avance POA', 'route' => 'ADM.AvancePOA.index', 'icon' => 'icon-dashboard.png', 'prefix' => 'ADM.AvancePOA'],
            ],
        ],
    ],

];
