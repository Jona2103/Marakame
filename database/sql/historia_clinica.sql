-- ============================================================
-- Historia Clínica — Departamento Médico (MED)
-- NOM-004-SSA3-2012 — Expediente Clínico
-- Ejecutar en DBeaver sobre la BD nubemarakame
-- ============================================================

CREATE TABLE historias_clinicas (
    id                          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id                  BIGINT UNSIGNED NOT NULL,
    admission_id                BIGINT UNSIGNED NULL,      -- FK opcional al ingreso activo
    medico_id                   BIGINT UNSIGNED NOT NULL,
    cedula_profesional          VARCHAR(30)     NULL,
    fecha                       DATETIME        NOT NULL,

    -- Datos personales adicionales al momento del ingreso
    religion                    VARCHAR(80)     NULL,

    -- Historia de consumo (cronológica)
    historia_consumo            TEXT            NULL,

    -- Antecedentes personales
    ant_alergias                TEXT            NULL,
    ant_medicos                 TEXT            NULL,   -- enfermedades previas
    ant_quirurgicos             TEXT            NULL,
    ant_transfusiones           TEXT            NULL,
    ant_sexuales                TEXT            NULL,   -- incluye test VIH
    ant_suicidas                TEXT            NULL,   -- ideación, planes, intentos previos

    -- Antecedentes familiares (JSON: padre, madre, hermanos, conyuge, hijos)
    ant_familiares              TEXT            NULL,

    -- Interrogatorio por aparatos y sistemas
    int_cabeza                  TEXT            NULL,
    int_cardiorespiratorio      TEXT            NULL,
    int_gastrointestinal        TEXT            NULL,
    int_genitourinario          TEXT            NULL,
    int_neuropsiquiatrico       TEXT            NULL,   -- alucinaciones, convulsiones, lagunas

    -- Exploración física — signos vitales actualizados
    exp_ta_sistolica            SMALLINT UNSIGNED NULL,
    exp_ta_diastolica           SMALLINT UNSIGNED NULL,
    exp_frecuencia_cardiaca     SMALLINT UNSIGNED NULL,
    exp_frecuencia_respiratoria TINYINT UNSIGNED  NULL,
    exp_temperatura             DECIMAL(4,1)    NULL,
    exp_peso                    DECIMAL(5,1)    NULL,
    exp_talla                   DECIMAL(3,2)    NULL,

    -- Exploración física — por regiones anatómicas
    exp_cabeza                  TEXT            NULL,
    exp_cuello                  TEXT            NULL,
    exp_torax                   TEXT            NULL,
    exp_abdomen                 TEXT            NULL,
    exp_extremidades            TEXT            NULL,

    -- Examen del estado mental (JSON)
    examen_mental               TEXT            NULL,

    -- Diagnósticos CIE-10 (JSON array: [{codigo, descripcion}, ...], máx 11)
    diagnosticos                TEXT            NULL,

    -- Plan y recomendaciones
    recomendaciones             TEXT            NULL,

    created_at                  TIMESTAMP       NULL,
    updated_at                  TIMESTAMP       NULL,

    CONSTRAINT fk_hc_patient   FOREIGN KEY (patient_id)   REFERENCES patients(id),
    CONSTRAINT fk_hc_medico    FOREIGN KEY (medico_id)    REFERENCES users(id),
    CONSTRAINT fk_hc_admission FOREIGN KEY (admission_id) REFERENCES admissions(id) ON DELETE SET NULL,

    INDEX idx_hc_patient   (patient_id),
    INDEX idx_hc_admission (admission_id),
    INDEX idx_hc_fecha     (fecha)
);
