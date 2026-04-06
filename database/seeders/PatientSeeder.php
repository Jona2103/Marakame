<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Crear 15 pacientes con datos realistas para clínica de adicciones/salud mental.
     */
    public function run(): void
    {
        $patients = [
            // ── Pacientes activos (internados) ───────────────
            [
                'folio' => 'MK-2026-001', 'first_name' => 'Miguel Ángel', 'last_name' => 'García',
                'middle_name' => 'Rodríguez', 'birth_date' => '1989-03-15', 'gender' => 'M',
                'curp' => 'GARM890315HJCRDN01', 'phone' => '3312345001',
                'emergency_phone' => '3398765001', 'emergency_contact_name' => 'Rosa García',
                'emergency_contact_relationship' => 'Madre',
                'address' => 'Av. Vallarta 1234, Col. Americana', 'city' => 'Guadalajara',
                'state' => 'Jalisco', 'zip' => '44160', 'blood_type' => 'O+',
                'allergies' => 'Penicilina', 'primary_diagnosis_cie10' => 'F10.2',
                'secondary_diagnosis_cie10' => 'F32.1', 'status' => 'active',
                'pre_diagnosis_notes' => 'Dependencia al alcohol con episodio depresivo moderado. Consumo diario de 8-10 cervezas durante 5 años.',
            ],
            [
                'folio' => 'MK-2026-002', 'first_name' => 'Andrea', 'last_name' => 'López',
                'middle_name' => 'Martínez', 'birth_date' => '1995-07-22', 'gender' => 'F',
                'curp' => 'LOMA950722MJCPRN02', 'phone' => '3312345002',
                'emergency_phone' => '3398765002', 'emergency_contact_name' => 'Pedro López',
                'emergency_contact_relationship' => 'Padre',
                'address' => 'Calle Morelos 567, Centro', 'city' => 'Zapopan',
                'state' => 'Jalisco', 'zip' => '45050', 'blood_type' => 'A+',
                'allergies' => null, 'primary_diagnosis_cie10' => 'F41.1',
                'secondary_diagnosis_cie10' => 'F50.0', 'status' => 'active',
                'pre_diagnosis_notes' => 'Trastorno de ansiedad generalizada con trastorno de conducta alimentaria. Pérdida de peso significativa en últimos 3 meses.',
            ],
            [
                'folio' => 'MK-2026-003', 'first_name' => 'Roberto', 'last_name' => 'Hernández',
                'middle_name' => 'Flores', 'birth_date' => '1982-11-08', 'gender' => 'M',
                'curp' => 'HEFR821108HJCRLB03', 'phone' => '3312345003',
                'emergency_phone' => '3398765003', 'emergency_contact_name' => 'María Flores',
                'emergency_contact_relationship' => 'Esposa',
                'address' => 'Blvd. Tepeyac 789', 'city' => 'Guadalajara',
                'state' => 'Jalisco', 'zip' => '44200', 'blood_type' => 'B+',
                'allergies' => 'Sulfonamidas', 'primary_diagnosis_cie10' => 'F14.2',
                'secondary_diagnosis_cie10' => 'F60.3', 'status' => 'active',
                'pre_diagnosis_notes' => 'Dependencia a cocaína con trastorno límite de personalidad. Historia de 3 internamientos previos.',
            ],
            [
                'folio' => 'MK-2026-004', 'first_name' => 'Sofía', 'last_name' => 'Ramírez',
                'middle_name' => 'Cruz', 'birth_date' => '2000-01-30', 'gender' => 'F',
                'curp' => 'RACS000130MJCMRF04', 'phone' => '3312345004',
                'emergency_phone' => '3398765004', 'emergency_contact_name' => 'Juan Ramírez',
                'emergency_contact_relationship' => 'Padre',
                'address' => 'Av. Patria 2345', 'city' => 'Zapopan',
                'state' => 'Jalisco', 'zip' => '45110', 'blood_type' => 'O-',
                'allergies' => null, 'primary_diagnosis_cie10' => 'F19.2',
                'secondary_diagnosis_cie10' => null, 'status' => 'active',
                'pre_diagnosis_notes' => 'Policonsumo (cannabis, metanfetamina). Primera internación. Familia motivada para tratamiento.',
            ],
            [
                'folio' => 'MK-2026-005', 'first_name' => 'Fernando', 'last_name' => 'Torres',
                'middle_name' => 'Vega', 'birth_date' => '1975-06-12', 'gender' => 'M',
                'curp' => 'TOVF750612HJCRRG05', 'phone' => '3312345005',
                'emergency_phone' => '3398765005', 'emergency_contact_name' => 'Carmen Torres',
                'emergency_contact_relationship' => 'Hermana',
                'address' => 'Calle Hidalgo 432', 'city' => 'Tlaquepaque',
                'state' => 'Jalisco', 'zip' => '45500', 'blood_type' => 'AB+',
                'allergies' => 'AINEs', 'primary_diagnosis_cie10' => 'F10.2',
                'secondary_diagnosis_cie10' => 'F17.2', 'status' => 'active',
                'pre_diagnosis_notes' => 'Alcoholismo crónico con tabaquismo. Hipertensión arterial como comorbilidad médica. 50 años, empleado.',
            ],

            // ── Pacientes dados de alta ──────────────────────
            [
                'folio' => 'MK-2026-006', 'first_name' => 'Diana', 'last_name' => 'Castillo',
                'middle_name' => 'Nava', 'birth_date' => '1998-09-03', 'gender' => 'F',
                'curp' => 'CAND980903MJCSTN06', 'phone' => '3312345006',
                'emergency_phone' => '3398765006', 'emergency_contact_name' => 'Laura Nava',
                'emergency_contact_relationship' => 'Madre',
                'address' => 'Av. México 876', 'city' => 'Guadalajara',
                'state' => 'Jalisco', 'zip' => '44600', 'blood_type' => 'A-',
                'allergies' => null, 'primary_diagnosis_cie10' => 'F32.2',
                'secondary_diagnosis_cie10' => null, 'status' => 'discharged',
                'pre_diagnosis_notes' => 'Episodio depresivo grave sin síntomas psicóticos. Alta por mejoría clínica tras 45 días.',
            ],
            [
                'folio' => 'MK-2026-007', 'first_name' => 'Alejandro', 'last_name' => 'Moreno',
                'middle_name' => 'Ríos', 'birth_date' => '1991-04-17', 'gender' => 'M',
                'curp' => 'MORA910417HJCRLX07', 'phone' => '3312345007',
                'emergency_phone' => '3398765007', 'emergency_contact_name' => 'José Moreno',
                'emergency_contact_relationship' => 'Padre',
                'address' => 'Calle Juárez 543', 'city' => 'Tonalá',
                'state' => 'Jalisco', 'zip' => '45400', 'blood_type' => 'B-',
                'allergies' => 'Metamizol', 'primary_diagnosis_cie10' => 'F15.2',
                'secondary_diagnosis_cie10' => 'F41.0', 'status' => 'discharged',
                'pre_diagnosis_notes' => 'Dependencia a metanfetaminas con trastorno de pánico. Alta médica tras 60 días de tratamiento.',
            ],

            // ── Pacientes en seguimiento post-alta ───────────
            [
                'folio' => 'MK-2026-008', 'first_name' => 'Valeria', 'last_name' => 'Ortiz',
                'middle_name' => 'Campos', 'birth_date' => '1993-12-25', 'gender' => 'F',
                'curp' => 'OICV931225MJCRMM08', 'phone' => '3312345008',
                'emergency_phone' => '3398765008', 'emergency_contact_name' => 'Carlos Ortiz',
                'emergency_contact_relationship' => 'Hermano',
                'address' => 'Circunvalación Norte 1200', 'city' => 'Guadalajara',
                'state' => 'Jalisco', 'zip' => '44260', 'blood_type' => 'O+',
                'allergies' => null, 'primary_diagnosis_cie10' => 'F12.2',
                'secondary_diagnosis_cie10' => 'F33.0', 'status' => 'follow_up',
                'pre_diagnosis_notes' => 'Dependencia a cannabis con depresión recurrente. En fase de seguimiento ambulatorio.',
            ],

            // ── Leads (prospectos) ───────────────────────────
            [
                'folio' => 'MK-2026-009', 'first_name' => 'Luis', 'last_name' => 'Vargas',
                'middle_name' => 'Salazar', 'birth_date' => '1987-02-14', 'gender' => 'M',
                'curp' => null, 'phone' => '3312345009',
                'emergency_phone' => '3398765009', 'emergency_contact_name' => 'Martha Salazar',
                'emergency_contact_relationship' => 'Madre',
                'address' => null, 'city' => 'Guadalajara',
                'state' => 'Jalisco', 'zip' => null, 'blood_type' => null,
                'allergies' => null, 'primary_diagnosis_cie10' => null,
                'secondary_diagnosis_cie10' => null, 'status' => 'lead',
                'pre_diagnosis_notes' => 'Contacto inicial por familiar. Reportan consumo de alcohol y posible depresión. Pendiente valoración.',
            ],
            [
                'folio' => 'MK-2026-010', 'first_name' => 'Carolina', 'last_name' => 'Jiménez',
                'middle_name' => 'Duarte', 'birth_date' => '2001-08-05', 'gender' => 'F',
                'curp' => null, 'phone' => '3312345010',
                'emergency_phone' => null, 'emergency_contact_name' => 'Elena Duarte',
                'emergency_contact_relationship' => 'Madre',
                'address' => null, 'city' => 'Tlajomulco',
                'state' => 'Jalisco', 'zip' => null, 'blood_type' => null,
                'allergies' => null, 'primary_diagnosis_cie10' => null,
                'secondary_diagnosis_cie10' => null, 'status' => 'lead',
                'pre_diagnosis_notes' => 'Llamada de madre preocupada por consumo de sustancias. Agendar cita de valoración.',
            ],

            // ── Programados ──────────────────────────────────
            [
                'folio' => 'MK-2026-011', 'first_name' => 'Javier', 'last_name' => 'Rosas',
                'middle_name' => 'Peña', 'birth_date' => '1996-05-20', 'gender' => 'M',
                'curp' => 'ROPJ960520HJCSXV11', 'phone' => '3312345011',
                'emergency_phone' => '3398765011', 'emergency_contact_name' => 'Isabel Peña',
                'emergency_contact_relationship' => 'Madre',
                'address' => 'Av. López Mateos Sur 3456', 'city' => 'Zapopan',
                'state' => 'Jalisco', 'zip' => '45070', 'blood_type' => 'A+',
                'allergies' => null, 'primary_diagnosis_cie10' => 'F10.1',
                'secondary_diagnosis_cie10' => null, 'status' => 'scheduled',
                'pre_diagnosis_notes' => 'Valoración completada. Uso nocivo de alcohol. Ingreso programado para próxima semana.',
            ],
            [
                'folio' => 'MK-2026-012', 'first_name' => 'Paulina', 'last_name' => 'Méndez',
                'middle_name' => 'Aguilar', 'birth_date' => '1990-10-31', 'gender' => 'F',
                'curp' => 'MEAP901031MJCNGL12', 'phone' => '3312345012',
                'emergency_phone' => '3398765012', 'emergency_contact_name' => 'Ricardo Méndez',
                'emergency_contact_relationship' => 'Esposo',
                'address' => 'Calle Independencia 789', 'city' => 'Guadalajara',
                'state' => 'Jalisco', 'zip' => '44100', 'blood_type' => 'O+',
                'allergies' => 'Ibuprofeno', 'primary_diagnosis_cie10' => 'F43.1',
                'secondary_diagnosis_cie10' => 'F10.1', 'status' => 'scheduled',
                'pre_diagnosis_notes' => 'TEPT con uso nocivo de alcohol como mecanismo de afrontamiento. Ingreso voluntario.',
            ],
        ];

        foreach ($patients as $data) {
            Patient::create($data);
        }
    }
}
