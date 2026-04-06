<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdmissionSeeder extends Seeder
{
    public function run(): void
    {
        $socialWorker = User::where('role', 'social_worker')->first();
        $receptionist = User::where('role', 'receptionist')->first();

        // ── Admisiones activas (pacientes internados) ────────
        $activePatients = Patient::where('status', 'active')->get();

        $admissionData = [
            1 => ['date' => now()->subDays(30), 'bed' => 'H-101', 'by' => $socialWorker, 'type' => 'voluntary',
                   'reason' => 'Ingreso voluntario por dependencia al alcohol. Paciente acepta tratamiento residencial de 90 días. Familia presente en el ingreso.'],
            2 => ['date' => now()->subDays(21), 'bed' => 'M-201', 'by' => $receptionist, 'type' => 'voluntary',
                   'reason' => 'Ingreso voluntario. TAG con TCA. Referida por psiquiatra externo Dr. Solís. Requiere estabilización nutricional y manejo farmacológico.'],
            3 => ['date' => now()->subDays(45), 'bed' => 'H-102', 'by' => $socialWorker, 'type' => 'involuntary',
                   'reason' => 'Ingreso involuntario por familia. Crisis por consumo activo de cocaína. Paciente agitado al ingreso. Consentimiento firmado por esposa.'],
            4 => ['date' => now()->subDays(14), 'bed' => 'M-202', 'by' => $socialWorker, 'type' => 'voluntary',
                   'reason' => 'Primer ingreso. Policonsumo cannabis/metanfetamina. Paciente motivada, acompañada por padre. Plan de 60 días.'],
            5 => ['date' => now()->subDays(60), 'bed' => 'H-103', 'by' => $receptionist, 'type' => 'voluntary',
                   'reason' => 'Ingreso por alcoholismo crónico. Comorbilidad: HTA. Requiere desintoxicación supervisada y ajuste de medicamentos.'],
        ];

        foreach ($activePatients as $i => $patient) {
            $data = $admissionData[$i + 1] ?? null;
            if (!$data) continue;

            Admission::create([
                'patient_id'               => $patient->id,
                'admitted_by'              => $data['by']->id,
                'author_role'              => $data['by']->role,
                'admission_date'           => $data['date'],
                'admission_type'           => $data['type'],
                'bed_number'               => $data['bed'],
                'status'                   => 'active',
                'admission_reason'         => $data['reason'],
                'responsible_family_member' => $patient->emergency_contact_name,
                'responsible_relationship'  => $patient->emergency_contact_relationship,
                'responsible_phone'         => $patient->emergency_phone,
            ]);
        }

        // ── Admisiones cerradas (pacientes dados de alta) ────
        $dischargedPatients = Patient::where('status', 'discharged')->get();

        foreach ($dischargedPatients as $patient) {
            Admission::create([
                'patient_id'                 => $patient->id,
                'admitted_by'                => $socialWorker->id,
                'author_role'                => $socialWorker->role,
                'admission_date'             => now()->subDays(90),
                'discharge_date'             => now()->subDays(15),
                'admission_type'             => 'voluntary',
                'bed_number'                 => 'H-10' . rand(4, 6),
                'status'                     => 'discharged',
                'admission_reason'           => 'Ingreso para tratamiento residencial.',
                'discharge_reason'           => 'Alta por mejoría clínica. Paciente cumplió objetivos terapéuticos.',
                'discharge_recommendations'  => "1. Continuar medicamento prescrito\n2. Asistir a grupo de apoyo semanal\n3. Seguimiento ambulatorio cada 15 días\n4. Evitar entornos de riesgo",
                'discharge_type'             => 'alta_medica',
                'responsible_family_member'  => $patient->emergency_contact_name,
                'responsible_relationship'   => $patient->emergency_contact_relationship,
                'responsible_phone'          => $patient->emergency_phone,
            ]);
        }
    }
}
