<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Crea un usuario en `usuarios` + su registro en `personal` por rol.
     * Password universal de desarrollo: "password"
     */
    public function run(): void
    {
        $areaId = fn(string $nombre): ?int =>
            DB::table('areas')->where('nombre', $nombre)->value('id');

        $dir   = $areaId('Dirección General');
        $cli   = $areaId('Departamento Clínico');
        $med   = $areaId('Departamento Médico');
        $ads   = $areaId('Departamento de Admisiones');
        $adm   = $areaId('Departamento de Administración');

        $users = [
            [
                'correo'    => 'director@marakame.mx',
                'nombre'    => 'Ricardo', 'apellido' => 'Mendoza Huerta',
                'puesto'    => 'director', 'rol_clave' => 'director',
                'id_area'   => $dir,
            ],
            [
                'correo'    => 'jefe.clinico@marakame.mx',
                'nombre'    => 'Luis', 'apellido' => 'Flores Bravo',
                'puesto'    => 'jefe_clinico', 'rol_clave' => 'jefe_clinico',
                'id_area'   => $cli,
            ],
            [
                'correo'    => 'medico@marakame.mx',
                'nombre'    => 'Alberto', 'apellido' => 'Navarro Cisneros',
                'puesto'    => 'medico', 'rol_clave' => 'medico',
                'id_area'   => $med,
            ],
            [
                'correo'    => 'enfermero@marakame.mx',
                'nombre'    => 'Patricia', 'apellido' => 'Ruiz Sánchez',
                'puesto'    => 'enfermero', 'rol_clave' => 'enfermero',
                'id_area'   => $med,
            ],
            [
                'correo'    => 'tsocial@marakame.mx',
                'nombre'    => 'Gabriela', 'apellido' => 'Herrera López',
                'puesto'    => 'social_worker', 'rol_clave' => 'social_worker',
                'id_area'   => $ads,
            ],
            [
                'correo'    => 'recepcion@marakame.mx',
                'nombre'    => 'Ana Lucía', 'apellido' => 'Ramírez Pérez',
                'puesto'    => 'recepcion', 'rol_clave' => 'recepcion',
                'id_area'   => $ads,
            ],
            [
                'correo'    => 'jefa.admisiones@marakame.mx',
                'nombre'    => 'Carmen', 'apellido' => 'Vega Torres',
                'puesto'    => 'jefa_admisiones', 'rol_clave' => 'jefa_admisiones',
                'id_area'   => $ads,
            ],
            [
                'correo'    => 'finanzas@marakame.mx',
                'nombre'    => 'Jorge', 'apellido' => 'Martínez Olvera',
                'puesto'    => 'jefa_administracion', 'rol_clave' => 'jefa_administracion',
                'id_area'   => $adm,
            ],
            [
                'correo'    => 'admin@marakame.mx',
                'nombre'    => 'Carlos', 'apellido' => 'Vargas Luna',
                'puesto'    => 'admin', 'rol_clave' => 'admin',
                'id_area'   => null,
            ],
        ];

        foreach ($users as $data) {
            // Evitar duplicados por correo
            $idUsuario = DB::table('usuarios')->where('correo', $data['correo'])->value('id_usuario');

            if (! $idUsuario) {
                $idUsuario = (string) Str::uuid();
                DB::table('usuarios')->insert([
                    'id_usuario' => $idUsuario,
                    'correo'     => $data['correo'],
                    'password'   => Hash::make('password'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Crear/actualizar personal
            $existePersonal = DB::table('personal')->where('id_usuario', $idUsuario)->exists();
            if (! $existePersonal) {
                DB::table('personal')->insert([
                    'id'         => (string) Str::uuid(),
                    'id_usuario' => $idUsuario,
                    'nombre'     => $data['nombre'],
                    'apellido'   => $data['apellido'],
                    'puesto'     => $data['puesto'],
                    'rol_clave'  => $data['rol_clave'],
                    'id_area'    => $data['id_area'],
                    'activo'     => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
