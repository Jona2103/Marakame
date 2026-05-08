<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $area = fn(string $nombre): ?int => DB::table('areas')->where('nombre', $nombre)->value('id');

        $clinico        = $area('Departamento Clínico');
        $medico         = $area('Departamento Médico');
        $admisiones     = $area('Departamento de Admisiones');
        $administracion = $area('Departamento de Administración');

        $roles = [
            ['clave' => 'director',               'label' => 'Director General',                  'id_area' => null],
            ['clave' => 'admin',                  'label' => 'Administrador del Sistema',          'id_area' => null],
            // ── Clínico ──────────────────────────────────────────────
            ['clave' => 'psicologo',              'label' => 'Psicóloga Clínica',                 'id_area' => $clinico],
            ['clave' => 'social_worker',          'label' => 'Trabajo Social',                    'id_area' => $admisiones],
            ['clave' => 'jefe_clinico',            'label' => 'Jefe Clínico',                      'id_area' => $clinico],
            ['clave' => 'terapeuta_grupo',         'label' => 'Terapeuta de Grupo',                'id_area' => $clinico],
            ['clave' => 'consejero_asignado',      'label' => 'Consejero Asignado',                'id_area' => $clinico],
            ['clave' => 'coterapeuta',             'label' => 'Coterapeuta',                       'id_area' => $clinico],
            ['clave' => 'terapeuta_post',          'label' => 'Terapeuta Post-Tratamiento',        'id_area' => $clinico],
            ['clave' => 'encargada_familia',       'label' => 'Encargada de Familia',              'id_area' => $clinico],
            // ── Médico ───────────────────────────────────────────────
            ['clave' => 'medico',                  'label' => 'Médico',                            'id_area' => $medico],
            ['clave' => 'doctor',                  'label' => 'Médico Psiquiatra',                 'id_area' => $medico],
            ['clave' => 'nutriologo',              'label' => 'Nutriólogo',                        'id_area' => $medico],
            ['clave' => 'enfermero',               'label' => 'Enfermero',                         'id_area' => $medico],
            ['clave' => 'jefe_medico',             'label' => 'Jefe de Depto Médico',              'id_area' => $medico],
            ['clave' => 'jefa_admisiones',         'label' => 'Jefa de Admisiones',                'id_area' => $admisiones],
            ['clave' => 'asesora',                 'label' => 'Asesora',                           'id_area' => $admisiones],
            ['clave' => 'encargada_prevencion',    'label' => 'Encargada de Prevención',           'id_area' => $admisiones],
            ['clave' => 'recepcion',               'label' => 'Recepción',                         'id_area' => $admisiones],
            ['clave' => 'director_admin',          'label' => 'Director General (Admin)',           'id_area' => $administracion],
            ['clave' => 'jefa_administracion',     'label' => 'Jefa de Depto Administración',      'id_area' => $administracion],
            ['clave' => 'asistente_contable',      'label' => 'Asistente Contable',                'id_area' => $administracion],
            ['clave' => 'asistente_direccion',     'label' => 'Asistente de Dirección',            'id_area' => $administracion],
            ['clave' => 'chofer_direccion',        'label' => 'Chofer de Dirección',               'id_area' => $administracion],
            ['clave' => 'finance',                 'label' => 'Encargada de Recursos Financieros', 'id_area' => $administracion],
            ['clave' => 'encargada_rh',            'label' => 'Encargada de Recursos Humanos',     'id_area' => $administracion],
            ['clave' => 'encargada_materiales',    'label' => 'Encargada de Recursos Materiales',  'id_area' => $administracion],
            ['clave' => 'unidad_juridica',         'label' => 'Titular Unidad Jurídica',           'id_area' => $administracion],
            ['clave' => 'unidad_transparencia',    'label' => 'Titular Unidad Transparencia',      'id_area' => $administracion],
            ['clave' => 'encargado_difusion',      'label' => 'Encargado de Difusión y Medios',    'id_area' => $administracion],
        ];

        DB::table('roles')->upsert($roles, ['clave'], ['label', 'id_area']);
    }
}
