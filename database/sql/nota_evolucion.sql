-- ============================================================
-- Nota de Evolución Médica — Departamento Médico (MED)
-- NOM-004-SSA3-2012 — Expediente Clínico
-- Ejecutar en DBeaver sobre la BD nubemarakame
-- ============================================================

CREATE TABLE notas_evolucion (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id              BIGINT UNSIGNED NOT NULL,
    admission_id            BIGINT UNSIGNED NULL,
    medico_id               BIGINT UNSIGNED NOT NULL,
    cedula_profesional      VARCHAR(30)     NULL,

    fecha                   DATE            NOT NULL,
    hora                    TIME            NOT NULL,
    no_sesion               SMALLINT UNSIGNED NULL,      -- calculado al crear

    -- Signos vitales de la sesión
    frecuencia_cardiaca     SMALLINT UNSIGNED NULL,      -- bpm
    frecuencia_respiratoria TINYINT UNSIGNED  NULL,      -- rpm
    temperatura             DECIMAL(4,1)    NULL,         -- °C
    ta_sistolica            SMALLINT UNSIGNED NULL,      -- mmHg
    ta_diastolica           SMALLINT UNSIGNED NULL,      -- mmHg
    peso                    DECIMAL(5,1)    NULL,         -- kg
    talla                   DECIMAL(3,2)    NULL,         -- m

    -- Contenido clínico
    evolucion_cuadro        TEXT            NULL,
    exploracion_fisica      TEXT            NULL,
    estudios_auxiliares     TEXT            NULL,
    diagnostico             TEXT            NULL,
    pronostico              TEXT            NULL,
    tratamiento_indicaciones TEXT           NULL,
    observaciones           TEXT            NULL,

    proxima_sesion          DATE            NULL,

    created_at              TIMESTAMP       NULL,
    updated_at              TIMESTAMP       NULL,

    CONSTRAINT fk_ne_patient   FOREIGN KEY (patient_id)   REFERENCES patients(id),
    CONSTRAINT fk_ne_medico    FOREIGN KEY (medico_id)    REFERENCES users(id),
    CONSTRAINT fk_ne_admission FOREIGN KEY (admission_id) REFERENCES admissions(id) ON DELETE SET NULL,

    INDEX idx_ne_patient   (patient_id),
    INDEX idx_ne_admission (admission_id),
    INDEX idx_ne_fecha     (fecha)
);
