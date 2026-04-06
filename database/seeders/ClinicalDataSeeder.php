<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use App\Models\VitalSign;
use Illuminate\Database\Seeder;

class ClinicalDataSeeder extends Seeder
{
    /**
     * Crear signos vitales, sesiones de terapia, notas de evolución
     * y recibos para los pacientes activos.
     */
    public function run(): void
    {
        $doctor      = User::where('role', 'doctor')->first();
        $psychologist = User::where('role', 'psychologist')->first();
        $nurse       = User::where('role', 'nurse')->first();
        $nutritionist = User::where('role', 'nutritionist')->first();
        $finance     = User::where('role', 'finance')->first();

        $activePatients = Patient::where('status', 'active')->get();

        foreach ($activePatients as $patient) {
            $this->seedVitalSigns($patient, $nurse);
            $this->seedTherapySessions($patient, $psychologist, $doctor);
            $this->seedEvolutionNotes($patient, $doctor, $psychologist, $nurse, $nutritionist);
            $this->seedTreatmentPlan($patient, $doctor, $psychologist);
            $this->seedReceipts($patient, $finance);
        }
    }

    private function seedVitalSigns(Patient $patient, User $nurse): void
    {
        // 5 registros de signos vitales por paciente (simulando días previos)
        for ($i = 4; $i >= 0; $i--) {
            VitalSign::create([
                'patient_id'        => $patient->id,
                'recorded_by'       => $nurse->id,
                'author_role'       => 'nurse',
                'recorded_at'       => now()->subDays($i)->setTime(7, 0),
                'temperature'       => fake()->randomFloat(1, 36.0, 37.5),
                'systolic_bp'       => fake()->numberBetween(110, 140),
                'diastolic_bp'      => fake()->numberBetween(60, 90),
                'heart_rate'        => fake()->numberBetween(60, 100),
                'respiratory_rate'  => fake()->numberBetween(14, 22),
                'oxygen_saturation' => fake()->numberBetween(94, 100),
                'weight'            => fake()->randomFloat(1, 55, 95),
                'glucose_level'     => fake()->numberBetween(70, 130),
                'pain_scale'        => (string) fake()->numberBetween(0, 4),
                'observations'      => $i === 0 ? 'Paciente estable, sin alteraciones.' : null,
                'is_alert_triggered' => false,
            ]);
        }
    }

    private function seedTherapySessions(Patient $patient, User $psychologist, User $doctor): void
    {
        // 3 sesiones de terapia por paciente
        $types = ['individual', 'group', 'family'];
        foreach ($types as $j => $type) {
            \App\Models\TherapySession::create([
                'patient_id'        => $patient->id,
                'therapist_id'      => $j === 2 ? $doctor->id : $psychologist->id,
                'author_role'       => $j === 2 ? 'doctor' : 'psychologist',
                'session_date'      => now()->subDays(10 - ($j * 3)),
                'session_type'      => $type,
                'modality'          => 'presential',
                'duration_minutes'  => $type === 'group' ? 90 : 50,
                'session_topic'     => match ($type) {
                    'individual' => 'Exploración de historia de consumo y factores de riesgo',
                    'group'      => 'Taller de habilidades sociales y prevención de recaídas',
                    'family'     => 'Psicoeducación familiar sobre el proceso de recuperación',
                },
                'patient_mood'      => fake()->randomElement(['estable', 'ansioso', 'motivado', 'irritable', 'reflexivo']),
                'session_notes'     => 'Paciente participativo durante la sesión. Se observa avance en conciencia de enfermedad.',
                'homework'          => $type === 'individual' ? 'Escribir carta de motivación para la recuperación.' : null,
                'next_session_plan' => 'Continuar con trabajo en estrategias de afrontamiento.',
                'status'            => 'completed',
            ]);
        }

        // 1 sesión futura programada
        \App\Models\TherapySession::create([
            'patient_id'        => $patient->id,
            'therapist_id'      => $psychologist->id,
            'author_role'       => 'psychologist',
            'session_date'      => now()->addDays(2)->setTime(10, 0),
            'session_type'      => 'individual',
            'modality'          => 'presential',
            'duration_minutes'  => 50,
            'session_topic'     => 'Seguimiento de plan terapéutico',
            'session_notes'     => '',
            'status'            => 'scheduled',
        ]);
    }

    private function seedEvolutionNotes(Patient $patient, User $doctor, User $psychologist, User $nurse, User $nutritionist): void
    {
        // Nota psiquiátrica
        \App\Models\EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $doctor->id,
            'author_role'  => 'doctor',
            'note_date'   => now()->subDays(5),
            'note_type'   => 'psychiatric',
            'subjective'  => 'Paciente refiere mejoría en estado de ánimo. Menor ansiedad. Sueño reparador.',
            'objective'   => 'Alerta, orientado, sin ideación suicida. Glasgow 15. Signos vitales estables.',
            'assessment'  => 'Evolución favorable con tratamiento farmacológico actual. Sin efectos adversos.',
            'plan'        => 'Continuar esquema actual. Revalorar en 7 días.',
            'content'     => 'Paciente evoluciona favorablemente. Se mantiene medicación actual.',
            'is_signed'   => true,
            'signed_at'   => now()->subDays(5),
        ]);

        // Nota psicológica
        \App\Models\EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $psychologist->id,
            'author_role'  => 'psychologist',
            'note_date'   => now()->subDays(3),
            'note_type'   => 'psychological',
            'subjective'  => 'Paciente expresa ambivalencia respecto a su proceso. Identifica patrones de consumo.',
            'objective'   => 'Cooperador en sesión. Capacidad de insight en desarrollo.',
            'assessment'  => 'Avance en fase contemplativa del cambio. Requiere reforzamiento motivacional.',
            'plan'        => 'Técnicas de entrevista motivacional. Trabajo en identificación de disparadores.',
            'content'     => 'Se trabajó en identificación de disparadores de consumo y desarrollo de estrategias alternativas.',
            'is_signed'   => true,
            'signed_at'   => now()->subDays(3),
        ]);

        // Nota de enfermería
        \App\Models\EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $nurse->id,
            'author_role'  => 'nurse',
            'note_date'   => now()->subDays(1),
            'note_type'   => 'nursing',
            'subjective'  => 'Paciente sin quejas. Refiere buen apetito y descanso adecuado.',
            'objective'   => 'SV estables. T: 36.5°C, TA: 120/80, FC: 72, FR: 16, SpO2: 98%.',
            'assessment'  => 'Estado general estable. Sin datos de alarma.',
            'plan'        => 'Continuar monitoreo de signos vitales cada turno. Administrar medicamentos indicados.',
            'content'     => 'Turno sin eventualidades. Medicamentos administrados en horario.',
            'is_signed'   => false,
            'signed_at'   => null,
        ]);

        // Nota nutricional
        \App\Models\EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $nutritionist->id,
            'author_role'  => 'nutritionist',
            'note_date'   => now()->subDays(2),
            'note_type'   => 'nutritional',
            'subjective'  => 'Paciente refiere mejoría en apetito. Tolera dieta indicada.',
            'objective'   => 'Peso actual: 72.5 kg. IMC: 24.1. Ingesta calórica estimada: 1800 kcal.',
            'assessment'  => 'Estado nutricional en recuperación. IMC dentro de rango normal.',
            'plan'        => 'Mantener dieta de 2000 kcal. Reevaluar en 1 semana.',
            'content'     => 'Plan alimenticio ajustado. Se refuerza hidratación adecuada.',
            'is_signed'   => true,
            'signed_at'   => now()->subDays(2),
        ]);
    }

    private function seedTreatmentPlan(Patient $patient, User $doctor, User $psychologist): void
    {
        \App\Models\TreatmentPlan::create([
            'patient_id'           => $patient->id,
            'created_by'           => $doctor->id,
            'author_role'          => 'doctor',
            'approved_by'          => $doctor->id,
            'plan_date'            => now()->subDays(25),
            'diagnosis_summary'    => "Diagnóstico: {$patient->primary_diagnosis_cie10}" .
                ($patient->secondary_diagnosis_cie10 ? " + {$patient->secondary_diagnosis_cie10}" : '') .
                ". {$patient->pre_diagnosis_notes}",
            'treatment_objectives' => "1. Lograr abstinencia completa\n2. Estabilización de estado de ánimo\n3. Desarrollar estrategias de afrontamiento\n4. Reinserción familiar y social\n5. Prevención de recaídas",
            'pharmacological_plan' => "- Sertralina 100mg c/24h (mañana)\n- Gabapentina 300mg c/8h\n- Clonazepam 0.5mg PRN (máx 2mg/día)\n- Tiamina 300mg c/24h\n- Ácido fólico 5mg c/24h",
            'psychological_plan'   => "- TCC individual 2x/semana\n- Terapia grupal 3x/semana\n- Entrevista motivacional\n- Terapia familiar quincenal\n- Prevención de recaídas (modelo Marlatt)",
            'nursing_plan'         => "- Signos vitales c/turno (c/6h)\n- Administración de medicamentos\n- CIWA-Ar si aplica\n- Supervisión de higiene y alimentación\n- Reporte de incidencias",
            'nutritional_plan'     => "- Dieta de 2000 kcal\n- Rica en vitaminas B y ácido fólico\n- Hidratación: mínimo 2L agua/día\n- Evitar cafeína en exceso\n- Reevaluación semanal de peso e IMC",
            'social_work_plan'     => "- Entrevista familiar al ingreso\n- Visitas familiares programadas (dom 10-14h)\n- Coordinación con redes de apoyo\n- Plan de reinserción laboral\n- Vinculación con grupo AA/NA post-alta",
            'estimated_stay_days'  => 60,
            'status'               => 'active',
            'next_review_date'     => now()->addDays(5),
        ]);
    }

    private function seedReceipts(Patient $patient, User $finance): void
    {
        $admission = $patient->admissions()->where('status', 'active')->first();
        $folioNum = str_pad($patient->id, 4, '0', STR_PAD_LEFT);

        // Recibo de ingreso
        \App\Models\Receipt::create([
            'receipt_folio' => "REC-2026-{$folioNum}A",
            'patient_id'    => $patient->id,
            'admission_id'  => $admission?->id,
            'created_by'    => $finance->id,
            'author_role'   => 'finance',
            'amount'        => 45000.00,
            'concept'       => 'Cuota de internamiento mensual',
            'payment_method' => fake()->randomElement(['transfer', 'card', 'cash']),
            'reference_number' => 'REF-' . fake()->numerify('########'),
            'status'        => 'paid',
            'payment_date'  => now()->subDays(28),
            'notes'         => 'Pago de primer mes de internamiento.',
        ]);

        // Recibo pendiente
        \App\Models\Receipt::create([
            'receipt_folio' => "REC-2026-{$folioNum}B",
            'patient_id'    => $patient->id,
            'admission_id'  => $admission?->id,
            'created_by'    => $finance->id,
            'author_role'   => 'finance',
            'amount'        => 45000.00,
            'concept'       => 'Cuota de internamiento — segundo mes',
            'payment_method' => 'transfer',
            'status'        => 'pending',
            'notes'         => 'Pendiente de pago.',
        ]);
    }
}
