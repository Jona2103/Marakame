<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Crear un usuario por cada rol del sistema.
     * Password universal de desarrollo: "password"
     */
    public function run(): void
    {
        $users = [
            [
                'name'                 => 'Dr. Ricardo Mendoza Huerta',
                'email'                => 'director@marakame.mx',
                'role'                 => 'director',
                'professional_license' => '12345678',
                'specialty'            => 'Psiquiatría',
                'department'           => 'Dirección General',
                'phone'                => '3331001001',
            ],
            [
                'name'                 => 'Dr. Alberto Navarro Cisneros',
                'email'                => 'doctor@marakame.mx',
                'role'                 => 'doctor',
                'professional_license' => '87654321',
                'specialty'            => 'Psiquiatría y Adicciones',
                'department'           => 'Médico',
                'phone'                => '3331002002',
            ],
            [
                'name'                 => 'Lic. Mariana Torres Vega',
                'email'                => 'psicologa@marakame.mx',
                'role'                 => 'psychologist',
                'professional_license' => '11223344',
                'specialty'            => 'Psicología Clínica',
                'department'           => 'Clínica',
                'phone'                => '3331003003',
            ],
            [
                'name'                 => 'Enf. Patricia Ruiz Sánchez',
                'email'                => 'enfermeria@marakame.mx',
                'role'                 => 'nurse',
                'professional_license' => '55667788',
                'specialty'            => 'Enfermería General',
                'department'           => 'Médico',
                'phone'                => '3331004004',
            ],
            [
                'name'                 => 'Lic. Gabriela Herrera López',
                'email'                => 'tsocial@marakame.mx',
                'role'                 => 'social_worker',
                'professional_license' => '99887766',
                'specialty'            => 'Trabajo Social',
                'department'           => 'Admisiones',
                'phone'                => '3331005005',
            ],
            [
                'name'                 => 'Lic. Fernanda Díaz Morales',
                'email'                => 'nutricion@marakame.mx',
                'role'                 => 'nutritionist',
                'professional_license' => '44556677',
                'specialty'            => 'Nutrición Clínica',
                'department'           => 'Médico',
                'phone'                => '3331006006',
            ],
            [
                'name'                 => 'Ana Lucía Ramírez Pérez',
                'email'                => 'recepcion@marakame.mx',
                'role'                 => 'receptionist',
                'professional_license' => null,
                'specialty'            => null,
                'department'           => 'Admisiones',
                'phone'                => '3331007007',
            ],
            [
                'name'                 => 'C.P. Jorge Martínez Olvera',
                'email'                => 'finanzas@marakame.mx',
                'role'                 => 'finance',
                'professional_license' => '33445566',
                'specialty'            => 'Contaduría Pública',
                'department'           => 'Finanzas',
                'phone'                => '3331008008',
            ],
            [
                'name'                 => 'Lic. Eduardo Castillo Bravo',
                'email'                => 'juridico@marakame.mx',
                'role'                 => 'legal',
                'professional_license' => '22334455',
                'specialty'            => 'Derecho Sanitario',
                'department'           => 'Jurídica',
                'phone'                => '3331009009',
            ],
            [
                'name'                 => 'Ing. Carlos Vargas Luna',
                'email'                => 'admin@marakame.mx',
                'role'                 => 'admin',
                'professional_license' => null,
                'specialty'            => 'Sistemas',
                'department'           => 'TI',
                'phone'                => '3331010010',
            ],
        ];

        foreach ($users as $userData) {
            User::create(array_merge($userData, [
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]));
        }
    }
}
