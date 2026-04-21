<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Orden de ejecución (por dependencias FK):
     *   1. Users     → sin dependencias
     *   2. Patients  → sin dependencias
     *   3. Admissions → depende de patients, users
     *   4. ClinicalData → depende de patients, users, admissions
     */
    public function run(): void
    {
        $this->call([
            CitaStatusSeeder::class,   // 5 estados de cita (sin dependencias)
            UserSeeder::class,         // 10 usuarios (1 por rol)
            PatientSeeder::class,      // 12 pacientes
            AdmissionSeeder::class,    // 7 admisiones (5 activas + 2 cerradas)
            ClinicalDataSeeder::class, // Signos vitales, terapias, notas, planes, recibos
        ]);
    }
}
