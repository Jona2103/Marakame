-- ============================================================
-- Atención Médica a Personal — Departamento Médico (MED)
-- Consulta médica a empleados del Instituto Marakame
-- Ejecutar en DBeaver sobre la BD nubemarakame
-- ============================================================

CREATE TABLE atenciones_personal (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    personal_id             BIGINT UNSIGNED NOT NULL,   -- empleado atendido (FK a users)
    medico_id               BIGINT UNSIGNED NOT NULL,   -- médico que atiende (FK a users)

    fecha                   DATETIME        NOT NULL,
    area                    VARCHAR(100)    NULL,        -- área donde labora el empleado

    -- Signos vitales (TA, FC, FR, TEMP — formato oficial)
    ta_sistolica            SMALLINT UNSIGNED NULL,      -- mmHg
    ta_diastolica           SMALLINT UNSIGNED NULL,      -- mmHg
    frecuencia_cardiaca     SMALLINT UNSIGNED NULL,      -- bpm
    frecuencia_respiratoria TINYINT UNSIGNED  NULL,      -- rpm
    temperatura             DECIMAL(4,1)    NULL,         -- °C

    -- Antecedentes relevantes
    alergias                TEXT            NULL,
    enfermedades_cronicas   TEXT            NULL,
    cirugias                TEXT            NULL,

    -- Atención
    motivo_atencion         TEXT            NOT NULL,
    diagnostico             TEXT            NULL,
    tratamiento             TEXT            NULL,

    created_at              TIMESTAMP       NULL,
    updated_at              TIMESTAMP       NULL,

    CONSTRAINT fk_ap_personal FOREIGN KEY (personal_id) REFERENCES users(id),
    CONSTRAINT fk_ap_medico   FOREIGN KEY (medico_id)   REFERENCES users(id),

    INDEX idx_ap_personal (personal_id),
    INDEX idx_ap_fecha    (fecha)
);
